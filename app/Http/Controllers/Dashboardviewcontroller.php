<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\Project;
use App\Models\User;
use App\Models\RecurringTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DashboardViewController extends Controller
{
    /* ─────────────────────────────────────────
       HELPER
    ───────────────────────────────────────── */
    private function workspaceId(): ?int
    {
        /** @var User $user */
        $user = Auth::user();
        return $user->current_workspace_id
            ?? optional($user->workspaces()->first())->id;
    }


    public function overview()
    {
        $wsId = $this->workspaceId();

        // ── Stat cards ──────────────────────────────────────────────────
        $totalTasks = Task::where('workspace_id', $wsId)
            ->whereNull('archived_at')
            ->count();

        $completedTasks = Task::where('workspace_id', $wsId)
            ->whereNotNull('completed_at')
            ->count();

        $overdueTasks = Task::where('workspace_id', $wsId)
            ->whereDate('due_date', '<', now())
            ->whereNull('completed_at')
            ->whereNull('archived_at')
            ->count();

        $activeProjects = class_exists(Project::class)
            ? Project::where('workspace_id', $wsId)->count()
            : 0;

        // ── Task Distribution by Status using status_id ──────────────────
        $statuses = TaskStatus::where('workspace_id', $wsId)->get();
        
        $distribution = [];
        foreach ($statuses as $status) {
            $distribution[$status->name] = Task::where('workspace_id', $wsId)
                ->where('status_id', $status->id)
                ->whereNull('archived_at')
                ->count();
        }

        // Recent Activity
        $recentActivity = Task::where('workspace_id', $wsId)
            ->with(['creator:id,name', 'assignee:id,name', 'status:id,name'])
            ->latest('updated_at')
            ->take(6)
            ->get();

        // Overdue list
        $overdueList = Task::where('workspace_id', $wsId)
            ->whereDate('due_date', '<', now())
            ->whereNull('completed_at')
            ->whereNull('archived_at')
            ->with(['project:id,name', 'creator:id,name', 'status:id,name'])
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Upcoming Deadlines
        $upcomingDeadlines = Task::where('workspace_id', $wsId)
            ->whereBetween('due_date', [now(), now()->addDays(30)])
            ->whereNull('completed_at')
            ->whereNull('archived_at')
            ->with(['project:id,name', 'creator:id,name', 'status:id,name'])
            ->orderBy('due_date')
            ->take(5)
            ->get();

        return view('dashboard.overview', compact(
            'totalTasks',
            'completedTasks',
            'overdueTasks',
            'activeProjects',
            'distribution',
            'recentActivity',
            'overdueList',
            'upcomingDeadlines'
        ));
    }

    /* ─────────────────────────────────────────
       REPORT
    ───────────────────────────────────────── */
    public function report(Request $request)
    {
        $wsId = $this->workspaceId();
        $period = $request->get('period', 30);
        
        // Filter date range
        $startDate = $period ? Carbon::now()->subDays((int)$period) : null;

        // ── Completion Rate ──────────────────────────────────────────────
        $totalCount = Task::where('workspace_id', $wsId)
            ->whereNull('archived_at')
            ->when($startDate, function($q) use ($startDate) {
                $q->where('created_at', '>=', $startDate);
            })
            ->count();

        $completedCount = Task::where('workspace_id', $wsId)
            ->whereNotNull('completed_at')
            ->when($startDate, function($q) use ($startDate) {
                $q->where('completed_at', '>=', $startDate);
            })
            ->count();

        $completionRate = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;

        // ── On-time Rate ─────────────────────────────────────────────────
        $completedWithDueCount = Task::where('workspace_id', $wsId)
            ->whereNotNull('completed_at')
            ->whereNotNull('due_date')
            ->when($startDate, function($q) use ($startDate) {
                $q->where('completed_at', '>=', $startDate);
            })
            ->count();

        $completedOnTimeCount = Task::where('workspace_id', $wsId)
            ->whereNotNull('completed_at')
            ->whereNotNull('due_date')
            ->whereRaw('DATE(completed_at) <= DATE(due_date)')
            ->when($startDate, function($q) use ($startDate) {
                $q->where('completed_at', '>=', $startDate);
            })
            ->count();

        $onTimeRate = $completedWithDueCount > 0 ? round(($completedOnTimeCount / $completedWithDueCount) * 100) : 0;

        // ── Avg. Completion Time ─────────────────────────────────────────
        $avgDaysResult = Task::where('workspace_id', $wsId)
            ->whereNotNull('completed_at')
            ->whereNotNull('created_at')
            ->when($startDate, function($q) use ($startDate) {
                $q->where('completed_at', '>=', $startDate);
            })
            ->selectRaw('AVG(DATEDIFF(completed_at, created_at)) as avg_days')
            ->value('avg_days');

        $avgCompletionDays = round((float) $avgDaysResult, 1);

        // ── Productivity Trend (4 minggu terakhir) ───────────────────────
        $weeks = [];
        for ($i = 3; $i >= 0; $i--) {
            $start = Carbon::now()->startOfWeek()->subWeeks($i);
            $end = Carbon::now()->startOfWeek()->subWeeks($i)->endOfWeek();

            $count = Task::where('workspace_id', $wsId)
                ->whereNotNull('completed_at')
                ->whereBetween('completed_at', [$start, $end])
                ->count();

            $weeks[] = [
                'label' => $start->format('d M'),
                'value' => $count
            ];
        }

        // ── Member Performance (Menggunakan task_assignments) ──────────────
        $members = collect();
        
        // Ambil semua user_id dari task_assignments yang terhubung ke tasks di workspace ini
        $userIds = DB::table('task_assignments')
            ->join('tasks', 'task_assignments.task_id', '=', 'tasks.id')
            ->where('tasks.workspace_id', $wsId)
            ->whereNull('tasks.archived_at')
            ->when($startDate, function($q) use ($startDate) {
                $q->where('tasks.created_at', '>=', $startDate);
            })
            ->select('task_assignments.user_id')
            ->distinct()
            ->pluck('user_id');
        
        Log::info('User IDs found in task_assignments', [
            'count' => $userIds->count(),
            'ids' => $userIds->toArray()
        ]);
        
        if ($userIds->isNotEmpty()) {
            $users = User::whereIn('id', $userIds)->get()->keyBy('id');
            
            foreach ($userIds as $userId) {
                $user = $users->get($userId);
                if (!$user) continue;
                
                // Total tasks untuk user ini (dari task_assignments)
                $totalTasks = DB::table('task_assignments')
                    ->join('tasks', 'task_assignments.task_id', '=', 'tasks.id')
                    ->where('task_assignments.user_id', $userId)
                    ->where('tasks.workspace_id', $wsId)
                    ->whereNull('tasks.archived_at')
                    ->when($startDate, function($q) use ($startDate) {
                        $q->where('tasks.created_at', '>=', $startDate);
                    })
                    ->count();
                
                // Completed tasks untuk user ini
                $completedTasks = DB::table('task_assignments')
                    ->join('tasks', 'task_assignments.task_id', '=', 'tasks.id')
                    ->where('task_assignments.user_id', $userId)
                    ->where('tasks.workspace_id', $wsId)
                    ->whereNotNull('tasks.completed_at')
                    ->whereNull('tasks.archived_at')
                    ->when($startDate, function($q) use ($startDate) {
                        $q->where('tasks.completed_at', '>=', $startDate);
                    })
                    ->count();
                
                if ($totalTasks > 0) {
                    $members->push([
                        'name' => explode(' ', $user->name)[0],
                        'total' => $totalTasks,
                        'completed' => $completedTasks,
                    ]);
                }
            }
        }
        
        $members = $members->sortByDesc('total')->values();

        // Debug: log data untuk memastikan ada isinya
        Log::info('Member data for report', [
            'workspace_id' => $wsId,
            'period' => $period,
            'start_date' => $startDate,
            'user_ids_found' => $userIds->count(),
            'member_count' => $members->count(),
            'members' => $members->toArray()
        ]);

        // ── Recurring Task Performance ───────────────────────────────────
        $totalRecurring = 0;
        $completedRecurring = 0;
        $pendingRecurring = 0;

        if (class_exists(RecurringTask::class)) {
            $recurringQuery = RecurringTask::where('workspace_id', $wsId);
            if ($startDate) {
                $recurringQuery->where('created_at', '>=', $startDate);
            }
            $totalRecurring = $recurringQuery->count();
            $completedRecurring = 0;
            $pendingRecurring = $totalRecurring;
        }

        return view('dashboard.report', compact(
            'completionRate',
            'onTimeRate',
            'avgCompletionDays',
            'weeks',
            'members',
            'totalRecurring',
            'completedRecurring',
            'pendingRecurring'
        ));
    }
}