<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use App\Models\TaskStatus;
use App\Models\TaskPriority;
use App\Models\RecurringTask;
use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class TaskViewController extends Controller
{

    private function workspaceId(): int
    {
        /** @var User $user */
        $user = Auth::user();

        return $user->current_workspace_id
            ?? optional($user->workspaces()->first())->id;
    }

    private function authorizeTask(Task $task): void
    {
        abort_if($task->workspace_id !== $this->workspaceId(), 403);
    }

    public function overview(Request $request)
    {
        $wsId = $this->workspaceId();
        
        // ========== PENTING: Ambil project_id dari session jika tidak ada di URL ==========
        $projectId = $request->query('project_id');
        
        // Jika tidak ada di URL, cek dari session
        if (!$projectId && session()->has('selected_project_id')) {
            $projectId = session('selected_project_id');
        }
        
        // Get selected project if any
        $selectedProject = null;
        if ($projectId) {
            $selectedProject = Project::where('workspace_id', $wsId)
                ->where(function($q) {
                    $q->where('user_id', Auth::id())
                    ->orWhereHas('members', fn($m) => $m->where('user_id', Auth::id()));
                })
                ->find($projectId);
            
            // Simpan ke session jika project valid
            if ($selectedProject) {
                session(['selected_project_id' => $projectId]);
            } else {
                // Jika project tidak valid, hapus dari session
                session()->forget('selected_project_id');
                $projectId = null;
            }
        } else {
            // Jika tidak ada project_id, hapus dari session
            session()->forget('selected_project_id');
        }

        // Build tasks query
        $tasksQuery = Task::where('workspace_id', $wsId)
                ->whereNull('archived_at')
                ->with(['status', 'priority', 'project']);
        
        // Filter by project if selected
        if ($projectId && $selectedProject) {
            $tasksQuery->where('project_id', $projectId);
        }
        
        $all = $tasksQuery->get();

        $stats = [
            'total'       => $all->count(),
            'todo'        => $all->filter(fn($t) => optional($t->status)->name === 'To Do')->count(),
            'in_progress' => $all->filter(fn($t) => optional($t->status)->name === 'In Progress')->count(),
            'review'      => $all->filter(fn($t) => optional($t->status)->name === 'Review')->count(),
            'done'        => $all->filter(fn($t) => optional($t->status)->name === 'Done')->count(),
        ];

        $overdueTasks = $all->filter(
            fn($t) => $t->due_date
                && $t->due_date->isPast()
                && is_null($t->completed_at)
        )->values();

        $upcomingDeadlines = $all
            ->filter(fn($t) => $t->due_date && $t->due_date->isFuture())
            ->sortBy('due_date')
            ->take(5)
            ->values();

        // ── Project Progress ──────────────────────
        $projectProgress = Project::where('workspace_id', $wsId)
            ->where(function($q) {
                $q->where('user_id', Auth::id())
                ->orWhereHas('members', fn($m) => $m->where('user_id', Auth::id()));
            })
            ->with([
                'tasks' => fn($q) => $q->whereNull('archived_at')->with('status'),
                'members',
            ])
            ->get()
            ->map(function ($project) {
                $tasks = $project->tasks;

                $project->tasks_count       = $tasks->count();
                $project->done_count        = $tasks->filter(fn($t) => optional($t->status)->name === 'Done')->count();
                $project->in_progress_count = $tasks->filter(fn($t) => optional($t->status)->name === 'In Progress')->count();
                $project->review_count      = $tasks->filter(fn($t) => optional($t->status)->name === 'Review')->count();

                return $project;
            });

        return view('tasks.overview', compact(
            'stats',
            'overdueTasks',
            'upcomingDeadlines',
            'projectProgress',
            'selectedProject',
        ));
    }

    public function table(Request $request)
    {
        $wsId = $this->workspaceId();
        $selectedProjectId = session('selected_project_id');
        
        $query = Task::where('workspace_id', $wsId)
            ->whereNull('archived_at')
            ->with(['status', 'priority', 'project', 'assignees']);

        if ($selectedProjectId) {
            $query->where('project_id', $selectedProjectId);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->orderBy('created_at', 'desc')->get();
        
        $projects = Project::where('workspace_id', $wsId)->get();
        $priorities = TaskPriority::where('workspace_id', $wsId)->get();
        $statuses = TaskStatus::where('workspace_id', $wsId)->get();
        $users = User::whereHas('workspaces', function($q) use ($wsId) {
            $q->where('workspace_id', $wsId);
        })->get();

        return view('tasks.table', compact('tasks', 'projects', 'priorities', 'statuses', 'users', 'selectedProjectId'));
    }

    public function edit($id)
    {
        $task = Task::with(['priority', 'status', 'assignees'])->findOrFail($id);
        $this->authorizeTask($task);
        
        return response()->json([
            'success' => true,
            'task' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'priority_id' => $task->priority_id,
                'status_id' => $task->status_id,
                'assignee_id' => $task->assignees->first()?->id,
                'due_date' => $task->due_date instanceof Carbon ? $task->due_date->format('Y-m-d') : $task->due_date,
                'end_date' => $task->end_date instanceof Carbon ? $task->end_date->format('Y-m-d') : $task->end_date,
                'start_date' => $task->start_date instanceof Carbon ? $task->start_date->format('Y-m-d') : $task->start_date,
            ]
        ]);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $this->authorizeTask($task);

        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'priority_id' => 'nullable|exists:task_priorities,id',
            'status_id' => 'nullable|exists:task_statuses,id',
            'assignee_id' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'start_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();
        $updated = false;
        
        if ($request->has('title')) {
            $task->title = $validated['title'] ?: $task->title;
            $updated = true;
        }
        
        if ($request->has('description')) {
            $task->description = $validated['description'];
            $updated = true;
        }
        
        if ($request->has('priority_id')) {
            $task->priority_id = $validated['priority_id'];
            $updated = true;
        }
        
        if ($request->has('status_id')) {
            $task->status_id = $validated['status_id'];
            
            $status = TaskStatus::find($validated['status_id']);
            if ($status && strtolower($status->name) === 'done') {
                if (is_null($task->completed_at)) {
                    $task->completed_at = now();
                }
            } elseif ($task->completed_at && (!$status || strtolower($status->name) !== 'done')) {
                $task->completed_at = null;
            }
            $updated = true;
        }
        
        if ($request->has('due_date')) {
            $task->due_date = $validated['due_date'] ? Carbon::parse($validated['due_date']) : null;
            $updated = true;
        }
        
        if ($request->has('end_date')) {
            $task->end_date = $validated['end_date'] ? Carbon::parse($validated['end_date']) : null;
            $updated = true;
        }
        
        if ($request->has('start_date')) {
            $task->start_date = $validated['start_date'] ? Carbon::parse($validated['start_date']) : null;
            $updated = true;
        }
        
        if ($updated) {
            $task->save();
        }

        if ($request->has('assignee_id')) {
            if ($request->assignee_id) {
                $task->assignees()->sync([$request->assignee_id]);
            } else {
                $task->assignees()->detach();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'task' => $task->fresh(['priority', 'status', 'assignees'])
        ]);
    }

    public function toggleComplete(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $this->authorizeTask($task);
        
        $completed = $request->input('completed', false);
        
        if ($completed) {
            $task->completed_at = now();
            $message = 'Task marked as completed';
        } else {
            $task->completed_at = null;
            $message = 'Task reopened';
        }
        
        $task->save();
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'completed' => (bool) $completed
        ]);
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
            'status_id' => 'nullable|exists:task_statuses,id',
            'priority_id' => 'nullable|exists:task_priorities,id',
            'assignee_id' => 'nullable|exists:users,id',
        ]);
        
        $taskIds = $validated['task_ids'];
        $updateData = [];
        
        if (isset($validated['status_id'])) {
            $updateData['status_id'] = $validated['status_id'];
        }
        if (isset($validated['priority_id'])) {
            $updateData['priority_id'] = $validated['priority_id'];
        }
        
        if (!empty($updateData)) {
            Task::whereIn('id', $taskIds)->update($updateData);
        }
        
        if (isset($validated['assignee_id'])) {
            foreach ($taskIds as $taskId) {
                $task = Task::find($taskId);
                if ($task) {
                    if ($validated['assignee_id']) {
                        $task->assignees()->sync([$validated['assignee_id']]);
                    } else {
                        $task->assignees()->detach();
                    }
                }
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Tasks updated successfully',
            'updated_count' => count($taskIds)
        ]);
    }

    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
        ]);
        
        $taskIds = $validated['task_ids'];
        Task::whereIn('id', $taskIds)->update(['archived_at' => now()]);
        
        return response()->json([
            'success' => true,
            'message' => 'Tasks archived successfully',
            'deleted_count' => count($taskIds)
        ]);
    }

    public function getTaskData($id)
    {
        $task = Task::with(['priority', 'status', 'assignees', 'project'])->findOrFail($id);
        $this->authorizeTask($task);
        
        return response()->json([
            'success' => true,
            'task' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'priority_id' => $task->priority_id,
                'priority_name' => $task->priority?->name,
                'status_id' => $task->status_id,
                'status_name' => $task->status?->name,
                'assignee_id' => $task->assignees->first()?->id,
                'assignee_name' => $task->assignees->first()?->name,
                'project_id' => $task->project_id,
                'project_name' => $task->project?->name,
                'due_date' => $task->due_date instanceof Carbon ? $task->due_date->format('Y-m-d') : $task->due_date,
                'end_date' => $task->end_date instanceof Carbon ? $task->end_date->format('Y-m-d') : $task->end_date,
                'start_date' => $task->start_date instanceof Carbon ? $task->start_date->format('Y-m-d') : $task->start_date,
                'completed_at' => $task->completed_at instanceof Carbon ? $task->completed_at->format('Y-m-d H:i:s') : $task->completed_at,
                'created_at' => $task->created_at instanceof Carbon ? $task->created_at->format('Y-m-d H:i:s') : $task->created_at,
            ]
        ]);
    }

    public function kanban(Request $request)
    {
        $wsId = $this->workspaceId();
        $selectedProjectId = session('selected_project_id');

        $query = Task::where('workspace_id', $wsId)
            ->whereNull('archived_at')
            ->with(['status', 'priority', 'project', 'assignees']);

        if ($selectedProjectId) {
            $query->where('project_id', $selectedProjectId);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $allTasks = $query->get();
        $statusOrder = ['To Do', 'In Progress', 'Review', 'Done'];
        $grouped = $allTasks->groupBy(fn($t) => optional($t->status)->name ?? 'No Status');

        $columns = collect();
        foreach ($statusOrder as $statusName) {
            $columns->put($statusName, $grouped->get($statusName, collect()));
        }

        $projects = Project::where('workspace_id', $wsId)->get();
        $priorities = TaskPriority::where('workspace_id', $wsId)->get();
        $statuses = TaskStatus::where('workspace_id', $wsId)->get();
        $users = User::whereHas('workspaces', function($q) use ($wsId) {
            $q->where('workspace_id', $wsId);
        })->get();

        return view('tasks.kanban', compact('columns', 'projects', 'priorities', 'statuses', 'users', 'selectedProjectId'));
    }

    public function timeline(Request $request)
    {
        $wsId = $this->workspaceId();
        $mode = $request->get('mode', 'weekly');
        $selectedProjectId = session('selected_project_id');

        $query = Task::where('workspace_id', $wsId)
            ->whereNull('archived_at')
            ->whereNotNull('start_date')
            ->whereNotNull('due_date')
            ->with(['status', 'priority', 'project']);

        if ($selectedProjectId) {
            $query->where('project_id', $selectedProjectId);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->orderBy('start_date')->get();

        if ($mode === 'monthly') {
            $rangeStart = Carbon::now()->startOfMonth()->subMonth();
            $rangeEnd   = Carbon::now()->endOfMonth()->addMonth();
        } else {
            $rangeStart = Carbon::now()->startOfWeek(Carbon::SUNDAY)->subWeeks(2);
            $rangeEnd   = Carbon::now()->endOfWeek(Carbon::SATURDAY)->addWeeks(8);
        }

        $totalDays = $rangeStart->diffInDays($rangeEnd) + 1;
        $dateCols  = collect();
        for ($i = 0; $i < $totalDays; $i++) {
            $dateCols->push($rangeStart->copy()->addDays($i));
        }

        $projects = DB::table('projects')->where('workspace_id', $wsId)->get();

        return view('tasks.timeline', compact(
            'tasks', 'dateCols', 'rangeStart', 'rangeEnd',
            'totalDays', 'mode', 'projects', 'selectedProjectId'
        ));
    }

    public function getTimelineData(Request $request)
    {
        $wsId = $this->workspaceId();
        $mode = $request->get('mode', 'weekly');
        $selectedProjectId = session('selected_project_id');

        $query = Task::where('workspace_id', $wsId)
            ->whereNull('archived_at')
            ->whereNotNull('start_date')
            ->whereNotNull('due_date')
            ->with(['project']);

        if ($selectedProjectId) {
            $query->where('project_id', $selectedProjectId);
        }

        $tasks = $query->orderBy('start_date')->get()->map(function($task) {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'start_date' => $task->start_date->toDateString(),
                'due_date' => $task->due_date->toDateString(),
                'duration' => $task->start_date->diffInDays($task->due_date) + 1,
                'project_name' => $task->project->name ?? '-',
            ];
        });

        if ($mode === 'monthly') {
            $rangeStart = Carbon::now()->startOfMonth()->subMonth();
            $rangeEnd   = Carbon::now()->endOfMonth()->addMonth();
        } else {
            $rangeStart = Carbon::now()->startOfWeek(Carbon::SUNDAY)->subWeeks(2);
            $rangeEnd   = Carbon::now()->endOfWeek(Carbon::SATURDAY)->addWeeks(8);
        }

        $totalDays = $rangeStart->diffInDays($rangeEnd) + 1;
        $dateCols = [];
        for ($i = 0; $i < $totalDays; $i++) {
            $dateCols[] = $rangeStart->copy()->addDays($i)->toDateString();
        }

        return response()->json([
            'success' => true,
            'tasks' => $tasks,
            'dateCols' => $dateCols,
            'mode' => $mode
        ]);
    }

    public function recurring()
    {
        $wsId = $this->workspaceId();

        $tasks = RecurringTask::where('workspace_id', $wsId)
            ->orderBy('is_active', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tasks.recurring', compact('tasks'));
    }

    public function storeRecurring(Request $request)
    {
        $wsId = $this->workspaceId();
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'recurrence_type' => 'required|in:daily,weekly,monthly',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        $recurringTask = RecurringTask::create([
            'workspace_id' => $wsId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'recurrence_type' => $validated['recurrence_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
            'is_active' => true,
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Recurring task created successfully',
            'data' => $recurringTask
        ], 201);
    }

    public function editRecurring($id)
    {
        $wsId = $this->workspaceId();
        $task = RecurringTask::where('workspace_id', $wsId)->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'task' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'recurrence_type' => $task->recurrence_type,
                'start_date' => $task->start_date instanceof Carbon ? $task->start_date->format('Y-m-d') : $task->start_date,
                'end_date' => $task->end_date instanceof Carbon ? $task->end_date->format('Y-m-d') : $task->end_date,
                'is_active' => $task->is_active,
            ]
        ]);
    }

    public function updateRecurring(Request $request, $id)
    {
        $wsId = $this->workspaceId();
        $task = RecurringTask::where('workspace_id', $wsId)->findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'recurrence_type' => 'required|in:daily,weekly,monthly',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'recurrence_type' => $validated['recurrence_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
            'is_active' => $validated['is_active'] ?? $task->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Recurring task updated successfully',
            'data' => $task
        ]);
    }

    public function destroyRecurring($id)
    {
        $wsId = $this->workspaceId();
        $task = RecurringTask::where('workspace_id', $wsId)->findOrFail($id);
        
        $task->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Recurring task deleted successfully'
        ]);
    }

    public function toggleRecurringActive($id)
    {
        $wsId = $this->workspaceId();
        $task = RecurringTask::where('workspace_id', $wsId)->findOrFail($id);
        
        $task->is_active = !$task->is_active;
        $task->save();
        
        return response()->json([
            'success' => true,
            'message' => $task->is_active ? 'Recurring task activated' : 'Recurring task deactivated',
            'is_active' => $task->is_active
        ]);
    }

    public function store(Request $request)
    {
        $wsId = $this->workspaceId();
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'nullable|exists:projects,id',
            'assignee_id' => 'nullable|exists:users,id',
            'priority_id' => 'nullable|exists:task_priorities,id',
            'status_id' => 'nullable|exists:task_statuses,id',
            'due_date' => 'nullable|date',
            'start_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $taskData = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'workspace_id' => $wsId,
            'project_id' => $validated['project_id'] ?? null,
            'priority_id' => $validated['priority_id'] ?? null,
            'status_id' => $validated['status_id'] ?? null,
            'created_by' => Auth::id(),
            'task_number' => 'TASK-' . strtoupper(uniqid()),
        ];

        if ($request->has('start_date') && !empty($validated['start_date'])) {
            $taskData['start_date'] = Carbon::parse($validated['start_date']);
        }
        
        if ($request->has('due_date') && !empty($validated['due_date'])) {
            $taskData['due_date'] = Carbon::parse($validated['due_date']);
        }

        $task = Task::create($taskData);

        if (isset($validated['assignee_id']) && $validated['assignee_id']) {
            $task->assignees()->attach($validated['assignee_id'], [
                'assigned_at' => now()
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Task created successfully',
                'data' => $task->load(['priority', 'status', 'assignees', 'project'])
            ], 201);
        }

        return redirect()->route('tasks.table')
            ->with('success', 'Task created successfully');
    }

    /* ─────────────────────────────────────────
       ATTACHMENTS
    ───────────────────────────────────────── */

    public function attachments()
    {
        $wsId = $this->workspaceId();
        
        $attachments = Attachment::whereHas('task', function($q) use ($wsId) {
            $q->where('workspace_id', $wsId);
        })
        ->with(['user', 'task.project'])
        ->latest()
        ->get()
        ->map(function($attachment) {
            try {
                $attachment->public_url = Storage::disk('public')->url($attachment->path);
            } catch (\Exception $e) {
                $attachment->public_url = asset('storage/' . $attachment->path);
            }
            return $attachment;
        });
        
        $tasks = Task::where('workspace_id', $wsId)
            ->whereNull('archived_at')
            ->with('project')
            ->orderBy('title')
            ->get();
        
        return view('tasks.attachments', compact('attachments', 'tasks'));
    }

    public function storeAttachment(Request $request)
    {
        $wsId = $this->workspaceId();
        
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:10240',
            'task_id' => 'required|exists:tasks,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $task = Task::find($request->task_id);
        
        if ($task->workspace_id !== $wsId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $size = $file->getSize();
        
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('attachments', $filename, 'public');

        $attachment = Attachment::create([
            'task_id' => $request->task_id,
            'user_id' => Auth::id(),
            'filename' => $filename,
            'original_filename' => $originalName,
            'mime_type' => $file->getMimeType(),
            'size' => $size,
            'path' => $path,
            'disk' => 'public',
            'download_count' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'File uploaded successfully',
            'data' => $attachment
        ], 201);
    }

    public function downloadAttachment($id)
    {
        $wsId = $this->workspaceId();
        
        $attachment = Attachment::whereHas('task', function($query) use ($wsId) {
                $query->where('workspace_id', $wsId);
            })
            ->findOrFail($id);
        
        $attachment->increment('download_count');
        
        $path = storage_path('app/public/' . $attachment->path);
        
        if (!file_exists($path)) {
            abort(404, 'File not found');
        }
        
        return response()->download($path, $attachment->original_filename, [
            'Content-Type' => $attachment->mime_type,
        ]);
    }

    public function destroyAttachment($id)
    {
        $wsId = $this->workspaceId();
        
        $attachment = Attachment::whereHas('task', function($query) use ($wsId) {
                $query->where('workspace_id', $wsId);
            })
            ->findOrFail($id);
        
        if (Storage::disk('public')->exists($attachment->path)) {
            Storage::disk('public')->delete($attachment->path);
        }
        
        $attachment->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Attachment deleted successfully'
        ]);
    }
    
    public function restore($id)
    {
        $task = Task::findOrFail($id);
        $this->authorizeTask($task);

        $task->update(['archived_at' => null]);

        return redirect()->back()
            ->with('success', 'Task restored successfully');
    }

    public function destroy($id)
    {
        try {
            $task = Task::findOrFail($id);
            $this->authorizeTask($task);
            
            $task->archived_at = now();
            $task->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Task deleted successfully'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        } catch (\Exception $e) {
            \Log::error('Delete task error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete task: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Preview attachment file
     */
    public function previewAttachment($id)
    {
        $wsId = $this->workspaceId();
        
        $attachment = Attachment::whereHas('task', function($query) use ($wsId) {
                $query->where('workspace_id', $wsId);
            })
            ->findOrFail($id);
        
        if (!Storage::disk('public')->exists($attachment->path)) {
            abort(404, 'File not found');
        }
        
        $filePath = storage_path('app/public/' . $attachment->path);
        $mimeType = $attachment->mime_type;
        
        if (str_starts_with($mimeType, 'image/')) {
            return response()->file($filePath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=3600'
            ]);
        }
        
        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $attachment->original_filename . '"'
        ]);
    }
}