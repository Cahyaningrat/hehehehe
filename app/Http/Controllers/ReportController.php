<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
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

    public function productivity(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $start = $request->start_date ?? now()->subMonth();
        $end   = $request->end_date ?? now();
        
        $taskQuery = $this->getScopedTaskQuery($workspace);

        $report = (clone $taskQuery)
            ->whereBetween('completed_at', [$start, $end])
            ->whereHas('status', fn($q) => $q->where('is_completed', true))
            ->selectRaw('assignee_id, COUNT(*) as completed_tasks')
            ->groupBy('assignee_id')
            ->with('assignee:id,name')
            ->get();

        return response()->json(['success' => true, 'data' => $report]);
    }

    public function workload(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $taskQuery = $this->getScopedTaskQuery($workspace);

        $report = (clone $taskQuery)
            ->whereHas('status', fn($q) => $q->where('is_completed', false))
            ->selectRaw('assignee_id, COUNT(*) as active_tasks')
            ->groupBy('assignee_id')
            ->with('assignee:id,name')
            ->get();

        return response()->json(['success' => true, 'data' => $report]);
    }

    public function forecast(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $days = (int) $request->get('days', 30);
        $taskQuery = $this->getScopedTaskQuery($workspace);

        $forecast = (clone $taskQuery)
            ->whereBetween('due_date', [now(), now()->addDays($days)])
            ->whereHas('status', fn($q) => $q->where('is_completed', false))
            ->selectRaw('DATE(due_date) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json(['success' => true, 'data' => $forecast]);
    }

    public function kpi(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $period = $request->get('period', 'month');

        $start = match ($period) {
            'week'  => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'year'  => now()->startOfYear(),
            default => now()->startOfMonth()
        };
        
        $taskQuery = $this->getScopedTaskQuery($workspace);

        $totalTasks = (clone $taskQuery)
            ->where('created_at', '>=', $start)
            ->count();

        $completedTasks = (clone $taskQuery)
            ->where('created_at', '>=', $start)
            ->whereHas('status', fn($q) => $q->where('is_completed', true))
            ->count();

        $completionRate = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100, 2)
            : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'total_tasks'      => $totalTasks,
                'completed_tasks'  => $completedTasks,
                'completion_rate'  => $completionRate
            ]
        ]);
    }

    public function export(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'type'   => 'required|in:productivity,workload,forecast,kpi',
            'format' => 'nullable|in:csv'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $type = $request->type;
        
        // Call the method dynamically and get data
        $response = $this->$type($request, $workspace);
        $responseData = $response->getData();
        
        $data = $responseData->data ?? [];

        $filename = "report_{$type}_" . time() . ".csv";
        $path = "exports/{$filename}";

        // Create directory if not exists
        if (!Storage::exists('exports')) {
            Storage::makeDirectory('exports');
        }

        $handle = fopen(storage_path("app/{$path}"), 'w');

        if (!empty($data)) {
            // Get headers from first item
            $firstItem = (array) $data[0];
            fputcsv($handle, array_keys($firstItem));
            
            foreach ($data as $row) {
                fputcsv($handle, (array) $row);
            }
        } else {
            // Write empty data message
            fputcsv($handle, ['message']);
            fputcsv($handle, ['No data available for the selected period']);
        }

        fclose($handle);

        return response()->json([
            'success' => true,
            'data' => [
                'download_url' => Storage::url($path),
                'filename' => $filename
            ]
        ]);
    }
}