<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use App\Models\UserKpi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class ReportService
{
    /**
     * Generate productivity report
     */
    public function generateProductivityReport(Workspace $workspace, array $filters = []): array
    {
        $startDate = $filters['start_date'] ?? now()->startOfMonth();
        $endDate = $filters['end_date'] ?? now()->endOfMonth();

        // Overall stats
        $totalTasks = Task::where('workspace_id', $workspace->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $completedTasks = Task::where('workspace_id', $workspace->id)
            ->whereBetween('completed_at', [$startDate, $endDate])
            ->count();

        $overdueTasks = Task::where('workspace_id', $workspace->id)
            ->where('due_date', '<', now())
            ->whereNull('completed_at')
            ->whereBetween('due_date', [$startDate, $endDate])
            ->count();

        // Tasks by day
        $tasksByDay = Task::where('workspace_id', $workspace->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->mapWithKeys(fn($item) => [$item->date => $item->total]);

        // Completion trend
        $completionTrend = Task::where('workspace_id', $workspace->id)
            ->whereBetween('completed_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(completed_at) as date'), DB::raw('count(*) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->mapWithKeys(fn($item) => [$item->date => $item->total]);

        // User performance
        $userPerformance = $this->getUserPerformance($workspace, $startDate, $endDate);

        // Task type distribution
        $taskTypeDistribution = Task::where('workspace_id', $workspace->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('task_type', DB::raw('count(*) as total'))
            ->groupBy('task_type')
            ->get()
            ->mapWithKeys(fn($item) => [$item->task_type => $item->total]);

        return [
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d')
            ],
            'overall' => [
                'total_tasks' => $totalTasks,
                'completed_tasks' => $completedTasks,
                'completion_rate' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 2) : 0,
                'overdue_tasks' => $overdueTasks,
                'overdue_rate' => $totalTasks > 0 ? round(($overdueTasks / $totalTasks) * 100, 2) : 0
            ],
            'daily_stats' => [
                'tasks_created' => $tasksByDay,
                'tasks_completed' => $completionTrend
            ],
            'user_performance' => $userPerformance,
            'task_type_distribution' => $taskTypeDistribution
        ];
    }

    /**
     * Get user performance metrics
     */
    protected function getUserPerformance(Workspace $workspace, $startDate, $endDate): Collection
    {
        return $workspace->activeUsers()->get()->map(function ($user) use ($workspace, $startDate, $endDate) {
            $assigned = Task::where('workspace_id', $workspace->id)
                ->whereHas('assignees', fn($q) => $q->where('user_id', $user->id))
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();

            $completed = Task::where('workspace_id', $workspace->id)
                ->whereHas('assignees', fn($q) => $q->where('user_id', $user->id))
                ->whereBetween('completed_at', [$startDate, $endDate])
                ->count();

            $overdue = Task::where('workspace_id', $workspace->id)
                ->whereHas('assignees', fn($q) => $q->where('user_id', $user->id))
                ->where('due_date', '<', now())
                ->whereNull('completed_at')
                ->whereBetween('due_date', [$startDate, $endDate])
                ->count();

            // Get KPI if available
            $kpi = UserKpi::where('user_id', $user->id)
                ->where('workspace_id', $workspace->id)
                ->whereDate('period', $startDate)
                ->first();

            return [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'avatar' => $user->avatar_url
                ],
                'assigned' => $assigned,
                'completed' => $completed,
                'completion_rate' => $assigned > 0 ? round(($completed / $assigned) * 100, 2) : 0,
                'overdue' => $overdue,
                'overdue_rate' => $assigned > 0 ? round(($overdue / $assigned) * 100, 2) : 0,
                'kpi_score' => $kpi?->overall_score ?? null
            ];
        })->sortByDesc('completion_rate')->values();
    }

    /**
     * Generate task completion forecast
     */
    public function generateForecast(Workspace $workspace, int $days = 30): array
    {
        $historicalData = Task::where('workspace_id', $workspace->id)
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(completed_at) as date'), DB::raw('count(*) as completed'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Calculate average completion rate
        $avgDailyCompletion = $historicalData->avg('completed') ?? 0;

        // Get pending tasks
        $pendingTasks = Task::where('workspace_id', $workspace->id)
            ->whereNull('completed_at')
            ->whereHas('status', fn($q) => $q->where('is_completed', false))
            ->count();

        // Generate forecast
        $forecast = [];
        $remaining = $pendingTasks;

        for ($i = 1; $i <= $days; $i++) {
            $date = now()->addDays($i);
            $projected = min(round($avgDailyCompletion), $remaining);
            $remaining -= $projected;

            $forecast[] = [
                'date' => $date->format('Y-m-d'),
                'projected_completion' => $projected,
                'remaining_tasks' => max(0, $remaining)
            ];

            if ($remaining <= 0) {
                break;
            }
        }

        $completionDate = $remaining <= 0 ? now()->addDays(count($forecast)) : null;

        return [
            'current_pending' => $pendingTasks,
            'avg_daily_completion' => round($avgDailyCompletion, 2),
            'estimated_days_to_complete' => count($forecast),
            'estimated_completion_date' => $completionDate?->format('Y-m-d'),
            'forecast' => $forecast
        ];
    }

    /**
     * Generate workload distribution report
     */
    public function generateWorkloadReport(Workspace $workspace): array
    {
        $users = $workspace->activeUsers()->get();
        $workloadData = [];

        foreach ($users as $user) {
            $assignedTasks = Task::where('workspace_id', $workspace->id)
                ->whereHas('assignees', fn($q) => $q->where('user_id', $user->id))
                ->whereNull('completed_at')
                ->whereHas('status', fn($q) => $q->where('is_completed', false))
                ->with('priority')
                ->get();

            $totalHours = $assignedTasks->sum('estimated_hours');
            $highPriorityCount = $assignedTasks->filter(fn($t) => $t->priority?->level >= 80)->count();

            $workloadData[] = [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name
                ],
                'task_count' => $assignedTasks->count(),
                'total_hours' => $totalHours,
                'high_priority_count' => $highPriorityCount,
                'avg_task_hours' => $assignedTasks->count() > 0 
                    ? round($totalHours / $assignedTasks->count(), 2) 
                    : 0
            ];
        }

        // Calculate distribution
        $totalTasks = collect($workloadData)->sum('task_count');
        $totalHours = collect($workloadData)->sum('total_hours');

        return [
            'total_tasks' => $totalTasks,
            'total_hours' => $totalHours,
            'avg_tasks_per_user' => $users->count() > 0 ? round($totalTasks / $users->count(), 2) : 0,
            'avg_hours_per_user' => $users->count() > 0 ? round($totalHours / $users->count(), 2) : 0,
            'user_workloads' => $workloadData,
            'distribution_chart' => $this->generateDistributionChart($workloadData)
        ];
    }

    /**
     * Generate distribution chart data
     */
    protected function generateDistributionChart(array $workloadData): array
    {
        $labels = [];
        $taskData = [];
        $hourData = [];

        foreach ($workloadData as $data) {
            $labels[] = $data['user']['name'];
            $taskData[] = $data['task_count'];
            $hourData[] = $data['total_hours'];
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Tasks',
                    'data' => $taskData
                ],
                [
                    'label' => 'Hours',
                    'data' => $hourData
                ]
            ]
        ];
    }

    /**
     * Generate KPI report
     */
    public function generateKpiReport(Workspace $workspace, $period = null): array
    {
        $period = $period ?? now()->startOfMonth();
        
        $kpis = UserKpi::where('workspace_id', $workspace->id)
            ->whereDate('period', $period)
            ->with('user')
            ->get();

        $avgScores = [
            'completion_rate' => $kpis->avg('completion_rate') ?? 0,
            'accuracy_rate' => $kpis->avg('accuracy_rate') ?? 0,
            'quality_score' => $kpis->avg('quality_score') ?? 0,
            'focus_score' => $kpis->avg('focus_score') ?? 0,
            'collaboration_score' => $kpis->avg('collaboration_score') ?? 0,
            'overall_score' => $kpis->avg('overall_score') ?? 0
        ];

        $topPerformers = $kpis->sortByDesc('overall_score')->take(5)->values();
        $bottomPerformers = $kpis->sortBy('overall_score')->take(5)->values();

        return [
            'period' => $period->format('Y-m'),
            'total_users' => $kpis->count(),
            'average_scores' => $avgScores,
            'top_performers' => $topPerformers,
            'bottom_performers' => $bottomPerformers,
            'distribution' => [
                'excellent' => $kpis->filter(fn($k) => $k->overall_score >= 90)->count(),
                'good' => $kpis->filter(fn($k) => $k->overall_score >= 75 && $k->overall_score < 90)->count(),
                'average' => $kpis->filter(fn($k) => $k->overall_score >= 60 && $k->overall_score < 75)->count(),
                'below_average' => $kpis->filter(fn($k) => $k->overall_score < 60)->count()
            ]
        ];
    }
}