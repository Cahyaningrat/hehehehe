<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ActivityController extends Controller
{
    public function index(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_id'      => 'nullable|exists:users,id',
            'log_name'     => 'nullable|string',
            'from_date'    => 'nullable|date',
            'to_date'      => 'nullable|date|after_or_equal:from_date',
            'subject_type' => 'nullable|string',
            'per_page'     => 'nullable|integer|min:1|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $query = ActivityLog::where('workspace_id', $workspace->id)
            ->with(['user:id,name,email'])
            ->orderByDesc('created_at');

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->log_name) {
            $query->where('log_name', $request->log_name);
        }

        if ($request->subject_type) {
            $query->where('subject_type', $request->subject_type);
        }

        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $activities = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data'    => $activities
        ]);
    }

    public function activity(Request $request, ActivityLog $activity): JsonResponse
    {
        $activities = $request->user()
            ->activityLogs()
            ->with('workspace:id,name')
            ->orderByDesc('created_at')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data'    => $activities
        ]);
    }

    public function stats(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $days = (int) $request->get('days', 30);
        $startDate = now()->subDays($days);

        $stats = ActivityLog::where('workspace_id', $workspace->id)
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topUsers = ActivityLog::where('workspace_id', $workspace->id)
            ->where('created_at', '>=', $startDate)
            ->selectRaw('user_id, COUNT(*) as total')
            ->groupBy('user_id')
            ->with('user:id,name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'activity_by_day' => $stats,
                'top_active_users' => $topUsers
            ]
        ]);
    }

    public function export(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'from_date' => 'nullable|date',
            'to_date'   => 'nullable|date|after_or_equal:from_date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $query = ActivityLog::where('workspace_id', $workspace->id)
            ->with('user:id,name,email')
            ->orderByDesc('created_at');

        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $activities = $query->get();

        $filename = 'activity_export_' . time() . '.csv';
        $path = storage_path("app/exports/{$filename}");

        if (!is_dir(storage_path('app/exports'))) {
            mkdir(storage_path('app/exports'), 0755, true);
        }

        $handle = fopen($path, 'w');

        // Header
        fputcsv($handle, [
            'ID',
            'User',
            'Email',
            'Log Name',
            'Description',
            'Subject Type',
            'Created At'
        ]);

        foreach ($activities as $activity) {
            fputcsv($handle, [
                $activity->id,
                $activity->user?->name,
                $activity->user?->email,
                $activity->log_name,
                $activity->description,
                $activity->subject_type,
                $activity->created_at
            ]);
        }

        fclose($handle);

        return response()->json([
            'success' => true,
            'data' => [
                'download_url' => url("/storage/exports/{$filename}")
            ]
        ]);
    }
}
