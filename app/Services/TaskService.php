<?php

namespace App\Services;

use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\TaskLog;
use App\Models\TaskScore;
use App\Models\User;
use App\Models\Workspace;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    /**
     * Create a new task
     */
    public function createTask(Workspace $workspace, array $data, User $creator): Task
    {
        return DB::transaction(function () use ($workspace, $data, $creator) {
            // Generate task number
            $taskNumber = $this->generateTaskNumber($workspace);

            // Create task
            $task = Task::create([
                'task_number' => $taskNumber,
                'workspace_id' => $workspace->id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'content' => $data['content'] ?? null,
                'status_id' => $data['status_id'] ?? $workspace->taskStatuses()->where('is_default', true)->first()->id,
                'priority_id' => $data['priority_id'] ?? null,
                'created_by' => $creator->id,
                'parent_id' => $data['parent_id'] ?? null,
                'estimated_hours' => $data['estimated_hours'] ?? null,
                'story_points' => $data['story_points'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'due_date' => $data['due_date'] ?? null,
                'task_type' => $data['task_type'] ?? 'task',
                'privacy' => $data['privacy'] ?? 'public',
                'custom_fields' => $data['custom_fields'] ?? null,
                'order' => $this->getNextOrder($workspace, $data['status_id'] ?? null)
            ]);

            // Handle assignments
            if (isset($data['assignees'])) {
                $this->assignUsers($task, $data['assignees'], $creator);
            }

            // Handle tags
            if (isset($data['tags'])) {
                $task->tags()->sync($data['tags']);
            }

            // Calculate initial score
            $task->calculateScore();

            // Log creation
            TaskLog::create([
                'task_id' => $task->id,
                'user_id' => $creator->id,
                'action' => 'created',
                'description' => 'Task created',
                'new_values' => $task->toArray()
            ]);

            ActivityLog::create([
                'workspace_id' => $workspace->id,
                'user_id' => $creator->id,
                'log_name' => 'task',
                'description' => "Created task: {$task->title}",
                'subject_type' => Task::class,
                'subject_id' => $task->id
            ]);

            return $task->load(['status', 'priority', 'creator', 'assignees', 'tags']);
        });
    }

    /**
     * Update an existing task
     */
    public function updateTask(Task $task, array $data, User $updater): Task
    {
        return DB::transaction(function () use ($task, $data, $updater) {
            $oldValues = $task->toArray();

            // Update task
            $task->update($data);

            // Handle assignments if provided
            if (isset($data['assignees'])) {
                $this->syncAssignments($task, $data['assignees'], $updater);
            }

            // Handle tags if provided
            if (isset($data['tags'])) {
                $task->tags()->sync($data['tags']);
            }

            // Recalculate score if relevant fields changed
            if (isset($data['due_date']) || isset($data['priority_id']) || isset($data['estimated_hours'])) {
                $task->calculateScore();
            }

            // Log update
            TaskLog::create([
                'task_id' => $task->id,
                'user_id' => $updater->id,
                'action' => 'updated',
                'description' => 'Task updated',
                'old_values' => $oldValues,
                'new_values' => $task->toArray()
            ]);

            return $task->load(['status', 'priority', 'creator', 'assignees', 'tags']);
        });
    }

    /**
     * Delete a task
     */
    public function deleteTask(Task $task, User $deleter): bool
    {
        return DB::transaction(function () use ($task, $deleter) {
            // Log deletion
            TaskLog::create([
                'task_id' => $task->id,
                'user_id' => $deleter->id,
                'action' => 'deleted',
                'description' => 'Task deleted',
                'old_values' => $task->toArray()
            ]);

            ActivityLog::create([
                'workspace_id' => $task->workspace_id,
                'user_id' => $deleter->id,
                'log_name' => 'task',
                'description' => "Deleted task: {$task->title}",
                'subject_type' => Task::class,
                'subject_id' => $task->id
            ]);

            return $task->delete();
        });
    }

    /**
     * Change task status
     */
    public function changeStatus(Task $task, int $statusId, User $user): Task
    {
        $oldStatus = $task->status_id;
        
        $task->status_id = $statusId;
        
        // If moving to completed status
        $newStatus = $task->workspace->taskStatuses()->find($statusId);
        if ($newStatus && $newStatus->is_completed && !$task->completed_at) {
            $task->completed_at = now();
            $task->progress = 100;
        } elseif (!$newStatus->is_completed && $task->completed_at) {
            $task->completed_at = null;
        }
        
        $task->save();

        // Log status change
        TaskLog::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'action' => 'status_changed',
            'description' => "Status changed from {$oldStatus} to {$statusId}",
            'old_values' => ['status_id' => $oldStatus],
            'new_values' => ['status_id' => $statusId]
        ]);

        return $task->load('status');
    }

    /**
     * Update task progress
     */
    public function updateProgress(Task $task, int $progress, User $user): Task
    {
        $oldProgress = $task->progress;
        
        $task->progress = min(100, max(0, $progress));
        
        if ($task->progress === 100 && !$task->completed_at) {
            $task->completed_at = now();
            
            // Set to completed status
            $completedStatus = $task->workspace->taskStatuses()->where('is_completed', true)->first();
            if ($completedStatus) {
                $task->status_id = $completedStatus->id;
            }
        } elseif ($task->progress < 100 && $task->completed_at) {
            $task->completed_at = null;
        }
        
        $task->save();

        TaskLog::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'action' => 'progress_updated',
            'description' => "Progress updated from {$oldProgress}% to {$progress}%",
            'old_values' => ['progress' => $oldProgress],
            'new_values' => ['progress' => $progress]
        ]);

        return $task;
    }

    /**
     * Assign users to task
     */
    public function assignUsers(Task $task, array $userIds, User $assigner): array
    {
        $assigned = [];

        foreach ($userIds as $userId) {
            $assignment = TaskAssignment::firstOrCreate(
                [
                    'task_id' => $task->id,
                    'user_id' => $userId,
                    'role' => 'assignee'
                ],
                [
                    'assigned_by' => $assigner->id,
                    'assigned_at' => now(),
                    'is_primary' => empty($assigned) // First user as primary
                ]
            );

            if ($assignment->wasRecentlyCreated) {
                $assigned[] = $assignment->load('user');
                
                TaskLog::create([
                    'task_id' => $task->id,
                    'user_id' => $assigner->id,
                    'action' => 'assigned',
                    'description' => "Assigned to user: {$assignment->user->name}",
                    'new_values' => ['user_id' => $userId]
                ]);
            }
        }

        return $assigned;
    }

    /**
     * Sync task assignments
     */
    protected function syncAssignments(Task $task, array $userIds, User $syncer): void
    {
        $currentAssignees = $task->assignees()->pluck('user_id')->toArray();
        
        $toAdd = array_diff($userIds, $currentAssignees);
        $toRemove = array_diff($currentAssignees, $userIds);

        // Add new assignees
        foreach ($toAdd as $userId) {
            TaskAssignment::create([
                'task_id' => $task->id,
                'user_id' => $userId,
                'assigned_by' => $syncer->id,
                'assigned_at' => now()
            ]);

            TaskLog::create([
                'task_id' => $task->id,
                'user_id' => $syncer->id,
                'action' => 'assigned',
                'description' => "Assigned to user ID: {$userId}"
            ]);
        }

        // Remove assignees
        TaskAssignment::where('task_id', $task->id)
            ->whereIn('user_id', $toRemove)
            ->update(['unassigned_at' => now()]);

        foreach ($toRemove as $userId) {
            TaskLog::create([
                'task_id' => $task->id,
                'user_id' => $syncer->id,
                'action' => 'unassigned',
                'description' => "Unassigned from user ID: {$userId}"
            ]);
        }
    }

    /**
     * Get tasks for user in workspace
     */
    public function getUserTasks(Workspace $workspace, User $user, array $filters = []): LengthAwarePaginator
    {
        $query = Task::where('workspace_id', $workspace->id)
            ->with(['status', 'priority', 'creator', 'assignees', 'tags']);

        // Filter by assignments
        if (isset($filters['assigned_to'])) {
            if ($filters['assigned_to'] === 'me') {
                $query->whereHas('assignees', fn($q) => $q->where('user_id', $user->id));
            } elseif ($filters['assigned_to'] === 'unassigned') {
                $query->whereDoesntHave('assignees');
            }
        }

        // Filter by status
        if (isset($filters['status_id'])) {
            $query->where('status_id', $filters['status_id']);
        } elseif (isset($filters['status_type'])) {
            $query->whereHas('status', fn($q) => $q->where('type', $filters['status_type']));
        }

        // Filter by priority
        if (isset($filters['priority_id'])) {
            $query->where('priority_id', $filters['priority_id']);
        }

        // Filter by task type
        if (isset($filters['task_type'])) {
            $query->where('task_type', $filters['task_type']);
        }

        // Filter by tags
        if (isset($filters['tags'])) {
            $query->whereHas('tags', fn($q) => $q->whereIn('tags.id', (array) $filters['tags']));
        }

        // Date filters
        if (isset($filters['due_date_from'])) {
            $query->whereDate('due_date', '>=', $filters['due_date_from']);
        }
        if (isset($filters['due_date_to'])) {
            $query->whereDate('due_date', '<=', $filters['due_date_to']);
        }

        // Search
        if (isset($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('title', 'like', "%{$filters['search']}%")
                  ->orWhere('description', 'like', "%{$filters['search']}%")
                  ->orWhere('task_number', 'like', "%{$filters['search']}%");
            });
        }

        // Overdue filter
        if (isset($filters['overdue']) && $filters['overdue']) {
            $query->overdue();
        }

        // Sorting
        $sortField = $filters['sort_by'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        
        if ($sortField === 'priority_score') {
            $query->orderBy('score', $sortDirection);
        } else {
            $query->orderBy($sortField, $sortDirection);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get task details with related data
     */
    public function getTaskDetails(Task $task): Task
    {
        return $task->load([
            'status',
            'priority',
            'creator',
            'assignees',
            'tags',
            'comments' => fn($q) => $q->with('user')->latest(),
            'attachments',
            'children' => fn($q) => $q->with(['status', 'assignees']),
            'parent',
            'logs' => fn($q) => $q->with('user')->latest()->limit(10)
        ]);
    }

    /**
     * Generate unique task number
     */
    protected function generateTaskNumber(Workspace $workspace): string
    {
        $prefix = 'TASK';
        $year = now()->format('Y');
        
        $lastTask = Task::where('workspace_id', $workspace->id)
            ->whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastTask && preg_match('/-(\d+)$/', $lastTask->task_number, $matches)) {
            $number = intval($matches[1]) + 1;
        } else {
            $number = 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $year, $number);
    }

    /**
     * Get next order for task in status
     */
    protected function getNextOrder(Workspace $workspace, ?int $statusId): int
    {
        if (!$statusId) {
            return 0;
        }

        $maxOrder = Task::where('workspace_id', $workspace->id)
            ->where('status_id', $statusId)
            ->max('order');

        return ($maxOrder ?? -1) + 1;
    }

    /**
     * Duplicate a task
     */
    public function duplicateTask(Task $task, User $user): Task
    {
        return DB::transaction(function () use ($task, $user) {
            $newTask = $task->replicate();
            $newTask->title = $task->title . ' (Copy)';
            $newTask->task_number = $this->generateTaskNumber($task->workspace);
            $newTask->created_by = $user->id;
            $newTask->completed_at = null;
            $newTask->progress = 0;
            $newTask->save();

            // Duplicate tags
            $newTask->tags()->sync($task->tags->pluck('id'));

            // Duplicate assignments (optional)
            foreach ($task->assignees as $assignee) {
                $newTask->assignments()->create([
                    'user_id' => $assignee->id,
                    'assigned_by' => $user->id,
                    'assigned_at' => now()
                ]);
            }

            TaskLog::create([
                'task_id' => $newTask->id,
                'user_id' => $user->id,
                'action' => 'created',
                'description' => 'Task duplicated from #' . $task->task_number
            ]);

            return $newTask;
        });
    }

    /**
     * Get task statistics
     */
    public function getTaskStats(Workspace $workspace, ?User $user = null): array
    {
        $query = Task::where('workspace_id', $workspace->id);

        if ($user) {
            $query->whereHas('assignees', fn($q) => $q->where('user_id', $user->id));
        }

        $total = $query->count();
        $completed = (clone $query)->whereNotNull('completed_at')->count();
        $overdue = (clone $query)->overdue()->count();
        $dueToday = (clone $query)->dueToday()->count();

        $byStatus = (clone $query)
            ->select('status_id', DB::raw('count(*) as total'))
            ->with('status')
            ->groupBy('status_id')
            ->get()
            ->map(fn($item) => [
                'status' => $item->status?->name ?? 'Unknown',
                'color' => $item->status?->color,
                'count' => $item->total
            ]);

        $byPriority = (clone $query)
            ->select('priority_id', DB::raw('count(*) as total'))
            ->with('priority')
            ->groupBy('priority_id')
            ->get()
            ->map(fn($item) => [
                'priority' => $item->priority?->name ?? 'None',
                'color' => $item->priority?->color,
                'count' => $item->total
            ]);

        $byType = (clone $query)
            ->select('task_type', DB::raw('count(*) as total'))
            ->groupBy('task_type')
            ->get()
            ->mapWithKeys(fn($item) => [$item->task_type => $item->total]);

        return [
            'total' => $total,
            'completed' => $completed,
            'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 2) : 0,
            'overdue' => $overdue,
            'due_today' => $dueToday,
            'by_status' => $byStatus,
            'by_priority' => $byPriority,
            'by_type' => $byType
        ];
    }
}