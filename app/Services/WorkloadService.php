<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use App\Models\UserCapacity;
use Illuminate\Support\Collection;

class WorkloadService
{
    /**
     * Get workload summary for user
     */
    public function getUserWorkload(User $user, Workspace $workspace): array
    {
        $tasks = Task::query()
            ->where('workspace_id', $workspace->id)
            ->whereHas('assignees', fn ($q) => $q->where('user_id', $user->id))
            ->whereNull('completed_at')
            ->with(['priority', 'status'])
            ->get();

        $totalTasks = $tasks->count();
        $totalEstimatedHours = $tasks->sum('estimated_hours');

        $capacity = $this->getUserCapacity($user, $workspace);

        return [
            'total_tasks' => $totalTasks,
            'estimated_hours' => $totalEstimatedHours,
            'daily_capacity' => $capacity->daily_capacity_hours,
            'allocated_hours' => $capacity->allocated_hours,
            'available_hours' => $capacity->available_hours,
            'utilization_rate' => $capacity->utilization_rate,
            'status' => $this->getWorkloadStatus($capacity),
        ];
    }

    /**
     * Get workload per day for range
     */
    public function getWorkloadByDateRange(
        User $user,
        Workspace $workspace,
        string $startDate,
        string $endDate
    ): Collection {
        return Task::query()
            ->where('workspace_id', $workspace->id)
            ->whereHas('assignees', fn ($q) => $q->where('user_id', $user->id))
            ->whereBetween('due_date', [$startDate, $endDate])
            ->whereNull('completed_at')
            ->with('priority')
            ->get()
            ->groupBy(fn ($task) => optional($task->due_date)->format('Y-m-d'));
    }

    /**
     * Get team workload
     */
    public function getTeamWorkload(Workspace $workspace)
    {
        return User::query()
            ->whereHas('workspaces', fn ($q) =>
                $q->where('workspace_id', $workspace->id)
            )
            ->withCount([
                'tasks as active_tasks_count' => function ($q) use ($workspace) {
                    $q->where('workspace_id', $workspace->id)
                    ->whereNull('completed_at');
                }
            ])
            ->get()
            ->map(function (User $user) use ($workspace) {

                $capacity = $this->getUserCapacity($user, $workspace);

                return [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'active_tasks' => $user->active_tasks_count,
                    'capacity' => $capacity->daily_capacity_hours,
                    'allocated' => $capacity->allocated_hours,
                    'available' => $capacity->available_hours,
                    'utilization' => $capacity->utilization_rate,
                ];
            });
    }

    /**
     * Get or create capacity safely
     */
    protected function getUserCapacity(User $user, Workspace $workspace): UserCapacity
    {
        return UserCapacity::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'workspace_id' => $workspace->id,
                'date' => today(),
            ],
            [
                'daily_capacity_hours' => 8,
                'allocated_hours' => 0,
            ]
        );
    }

    /**
     * Determine workload status
     */
    protected function getWorkloadStatus(UserCapacity $capacity): string
    {
        $rate = $capacity->utilization_rate;

        if ($rate >= 100) {
            return 'overloaded';
        }

        if ($rate >= 75) {
            return 'high';
        }

        if ($rate >= 40) {
            return 'balanced';
        }

        return 'low';
    }
}