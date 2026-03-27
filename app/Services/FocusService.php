<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Models\TaskLog;
use App\Models\Workspace;
use App\Models\UserCapacity;
use Illuminate\Support\Collection;

class FocusService
{
    public function getFocusTasks(
        User $user,
        Workspace $workspace,
        array $options = []
    ): Collection {

        $limit = $options['limit'] ?? 10;
        $includeCompleted = $options['include_completed'] ?? false;

        $capacity = $this->getUserCapacity($user, $workspace);

        return $this->baseTaskQuery($user, $workspace, $includeCompleted)
            ->with(['status', 'priority', 'tags'])
            ->get()
            ->map(fn($task) => $this->appendFocusScore($task, $capacity))
            ->sortByDesc('focus_score')
            ->take($limit)
            ->values();
    }

    public function getFocusRecommendations(User $user, Workspace $workspace): array
    {
        $capacity = $this->getUserCapacity($user, $workspace);
        $tasks = $this->getFocusTasks($user, $workspace, ['limit' => 5]);

        return [
            'capacity' => [
                'total' => $capacity->daily_capacity_hours,
                'allocated' => $capacity->allocated_hours,
                'available' => $capacity->available_hours,
                'utilization' => $capacity->utilization_rate . '%'
            ],
            'focus_tasks' => $tasks,
            'time_blocks' => $this->suggestTimeBlocks($capacity, $tasks),
            'group_suggestions' => $this->suggestTaskGrouping($tasks),
            'focus_score' => $this->calculateUserFocusScore($user, $workspace),
        ];
    }

    public function getFocusHistory(
        User $user,
        Workspace $workspace,
        int $days = 7
    ): array {

        $history = [];

        for ($i = $days - 1; $i >= 0; $i--) {

            $date = now()->subDays($i);

            $completed = $this->tasksCompletedOn($user, $workspace, $date);
            $due = $this->tasksDueOn($user, $workspace, $date);

            $history[] = [
                'date' => $date->format('Y-m-d'),
                'day' => $date->format('D'),
                'completed' => $completed,
                'focus_score' => $due === 0
                    ? 100
                    : round(($completed / $due) * 100, 2),
            ];
        }

        return $history;
    }

    // QUERY 
    protected function baseTaskQuery(
        User $user,
        Workspace $workspace,
        bool $includeCompleted = false
    ) {
        $query = Task::query()
            ->where('workspace_id', $workspace->id)
            ->whereHas('assignees', fn($q) => $q->where('user_id', $user->id));

        if (!$includeCompleted) {
            $query->whereNull('completed_at')
                ->whereHas('status', fn($q) => $q->where('is_completed', false));
        }

        return $query;
    }

    protected function tasksCompletedOn(User $user, Workspace $workspace, $date): int
    {
        return $this->baseTaskQuery($user, $workspace)
            ->whereBetween('completed_at', [
                $date->copy()->startOfDay(),
                $date->copy()->endOfDay(),
            ])
            ->count();
    }

    protected function tasksDueOn(User $user, Workspace $workspace, $date): int
    {
        return $this->baseTaskQuery($user, $workspace)
            ->whereBetween('due_date', [
                $date->copy()->startOfDay(),
                $date->copy()->endOfDay(),
            ])
            ->count();
    }

    // FOCUS SCORE
    protected function appendFocusScore($task, ?UserCapacity $capacity)
    {
        $task->focus_score = $this->calculateFocusScore($task, $capacity);
        return $task;
    }

    protected function calculateFocusScore(Task $task, ?UserCapacity $capacity): float
    {
        return round(
            $this->priorityScore($task)
            + $this->urgencyScore($task)
            + $this->capacityScore($task, $capacity)
            + $this->dependencyScore($task)
            + $this->freshnessScore($task),
            2
        );
    }

    protected function priorityScore(Task $task): float
    {
        return $task->priority
            ? $task->priority->level * 0.3
            : 0;
    }

    protected function urgencyScore(Task $task): float
    {
        if (!$task->due_date) return 0;

        $days = now()->diffInDays($task->due_date, false);

        return match (true) {
            $days < 0 => 100 * 0.25,
            $days === 0 => 90 * 0.25,
            $days <= 2 => 70 * 0.25,
            $days <= 5 => 50 * 0.25,
            default => 30 * 0.25,
        };
    }

    protected function capacityScore(Task $task, ?UserCapacity $capacity): float
    {
        if (!$capacity || !$task->estimated_hours || $capacity->available_hours <= 0) {
            return 0;
        }

        $ratio = ($task->estimated_hours / $capacity->available_hours) * 100;
        return (100 - min(100, $ratio)) * 0.2;
    }

    protected function dependencyScore(Task $task): float
    {
        $count = count($task->dependencies ?? []);

        return match (true) {
            $count === 0 => 100 * 0.15,
            $count <= 2 => 60 * 0.15,
            default => 30 * 0.15,
        };
    }

    protected function freshnessScore(Task $task): float
    {
        $days = $task->created_at->diffInDays(now());

        return match (true) {
            $days <= 1 => 100 * 0.10,
            $days <= 3 => 80 * 0.10,
            $days <= 7 => 60 * 0.10,
            default => 40 * 0.10,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | USER FOCUS SCORE
    |--------------------------------------------------------------------------
    */

    protected function calculateUserFocusScore(User $user, Workspace $workspace): float
    {
        $today = now();

        $completed = $this->tasksCompletedOn($user, $workspace, $today);
        $due = $this->tasksDueOn($user, $workspace, $today);

        if ($due === 0) return 100;

        $rate = ($completed / $due) * 100;

        $contextSwitches = TaskLog::where('user_id', $user->id)
            ->whereBetween('created_at', [
                now()->startOfDay(),
                now()->endOfDay(),
            ])
            ->where('action', 'status_changed')
            ->distinct('task_id')
            ->count('task_id');

        return max(0, min(100, $rate - ($contextSwitches * 2)));
    }

    /*
    |--------------------------------------------------------------------------
    | CAPACITY
    |--------------------------------------------------------------------------
    */

    public function getUserCapacity(User $user, Workspace $workspace): UserCapacity
    {
        return UserCapacity::firstOrCreate(
            [
                'user_id' => $user->id,
                'workspace_id' => $workspace->id,
                'date' => today(),
            ],
            [
                'daily_capacity_hours' => 8,
                'allocated_hours' => 0,
                'focus_tags' => [],
                'blocked_slots' => [],
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RECOMMENDATIONS
    |--------------------------------------------------------------------------
    */

    protected function suggestTimeBlocks(UserCapacity $capacity, Collection $tasks): array
    {
        if ($capacity->available_hours <= 0) {
            return [['message' => 'No available capacity today']];
        }

        return [
            [
                'time' => '09:00 - 12:00',
                'type' => 'deep_work',
                'suggestion' => 'Schedule high-priority tasks here',
            ],
            [
                'time' => '13:00 - 16:00',
                'type' => 'collaboration',
                'suggestion' => 'Meetings & collaborative tasks',
            ],
        ];
    }

    protected function suggestTaskGrouping(Collection $tasks): array
    {
        return $tasks
            ->flatMap(fn($task) => $task->tags)
            ->groupBy('name')
            ->filter(fn($group) => $group->count() >= 2)
            ->map(fn($group, $name) => [
                'tag' => $name,
                'tasks' => $group->count(),
                'suggestion' => "Batch {$name} tasks to reduce context switching",
            ])
            ->values()
            ->toArray();
    }
}