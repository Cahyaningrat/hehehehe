<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get base task query scoped to user's accessible projects
     */
    private function getScopedTaskQuery(Workspace $workspace)
    {
        $userId = Auth::id();
        
        // Get project IDs where user is a member
        $projectIds = Project::where('workspace_id', $workspace->id)
            ->where(function($query) use ($userId) {
                $query->whereHas('members', function($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
                // Uncomment if owner_id column exists
                // ->orWhere('owner_id', $userId);
            })
            ->pluck('id')
            ->toArray();
        
        $query = Task::where('workspace_id', $workspace->id);
        
        if (!empty($projectIds)) {
            $query->whereIn('project_id', $projectIds);
        } else {
            // Return empty result if no projects accessible
            $query->whereRaw('1 = 0');
        }
        
        return $query;
    }

    public function index(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $user = $request->user();
        $taskQuery = $this->getScopedTaskQuery($workspace);
        
        $dashboard = [
            'total_tasks' => (clone $taskQuery)->count(),
            'my_tasks' => (clone $taskQuery)->where('assignee_id', $user->id)->count(),
            'completed_tasks' => (clone $taskQuery)
                ->whereHas('status', fn($q) => $q->where('is_completed', true))
                ->count(),
            'overdue_tasks' => (clone $taskQuery)
                ->whereDate('due_date', '<', now())
                ->whereHas('status', fn($q) => $q->where('is_completed', false))
                ->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $dashboard
        ]);
    }

    public function taskStats(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $stats = $this->getScopedTaskQuery($workspace)
            ->selectRaw('status_id, COUNT(*) as total')
            ->groupBy('status_id')
            ->with('status:id,name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    public function activity(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $limit = (int) $request->get('limit', 20);
        
        // Get accessible project IDs
        $projectIds = Project::where('workspace_id', $workspace->id)
            ->whereHas('members', fn($q) => $q->where('user_id', Auth::id()))
            ->pluck('id')
            ->toArray();
        
        $activity = DB::table('activity_logs')
            ->where('workspace_id', $workspace->id)
            ->whereIn('project_id', $projectIds)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $activity
        ]);
    }

    public function upcoming(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $days = (int) $request->get('days', 7);
        
        $tasks = $this->getScopedTaskQuery($workspace)
            ->whereBetween('due_date', [now(), now()->addDays($days)])
            ->whereHas('status', fn($q) => $q->where('is_completed', false))
            ->with(['assignee:id,name', 'priority:id,name', 'project:id,name'])
            ->orderBy('due_date')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $tasks
        ]);
    }

    public function workload(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $workload = $this->getScopedTaskQuery($workspace)
            ->whereHas('status', fn($q) => $q->where('is_completed', false))
            ->selectRaw('assignee_id, COUNT(*) as total')
            ->groupBy('assignee_id')
            ->with('assignee:id,name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $workload
        ]);
    }
}