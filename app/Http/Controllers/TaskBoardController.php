<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TaskBoardController extends Controller
{
    public function index(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $query = Task::where('workspace_id', $workspace->id)
            ->with(['assignee', 'priority', 'tags', 'status']);

        // Filters
        if ($request->assignee_id) {
            $query->where('assignee_id', $request->assignee_id);
        }

        if ($request->priority_id) {
            $query->where('priority_id', $request->priority_id);
        }

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->tags) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->whereIn('tags.id', (array) $request->tags);
            });
        }

        $tasks = $query->orderBy('position')->get()
            ->groupBy('status_id');

        return response()->json([
            'success' => true,
            'data' => $tasks
        ]);
    }

    public function updatePosition(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'task_id'       => 'required|exists:tasks,id',
            'status_id'     => 'required|exists:task_statuses,id',
            'position'      => 'required|integer|min:0',
            'old_status_id' => 'sometimes|exists:task_statuses,id',
            'old_position'  => 'sometimes|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $task = Task::findOrFail($request->task_id);

        if (!$request->user()->can('update', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        DB::transaction(function () use ($request, $task) {

            // Jika pindah kolom
            if ($request->old_status_id && $request->old_status_id != $request->status_id) {

                // Rapikan posisi lama
                Task::where('status_id', $request->old_status_id)
                    ->where('position', '>', $request->old_position)
                    ->decrement('position');

                // Geser posisi baru
                Task::where('status_id', $request->status_id)
                    ->where('position', '>=', $request->position)
                    ->increment('position');

                $task->update([
                    'status_id' => $request->status_id,
                    'position'  => $request->position
                ]);

            } else {

                // Dalam kolom yang sama
                Task::where('status_id', $request->status_id)
                    ->whereBetween('position', [
                        min($request->old_position, $request->position),
                        max($request->old_position, $request->position)
                    ])
                    ->where('id', '!=', $task->id)
                    ->increment(
                        'position',
                        $request->position < $request->old_position ? 1 : -1
                    );

                $task->update([
                    'position' => $request->position
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Task position updated'
        ]);
    }

    public function reorderColumn(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status_id'  => 'required|exists:task_statuses,id',
            'task_ids'   => 'required|array',
            'task_ids.*' => 'exists:tasks,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        DB::transaction(function () use ($request) {
            foreach ($request->task_ids as $index => $taskId) {
                Task::where('id', $taskId)
                    ->update([
                        'status_id' => $request->status_id,
                        'position'  => $index
                    ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Column reordered'
        ]);
    }

    public function settings(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $settings = DB::table('board_settings')
            ->where('workspace_id', $workspace->id)
            ->where('user_id', $request->user()->id)
            ->first();

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    public function updateSettings(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('update', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'group_by'           => 'in:status,priority,assignee,none',
            'sort_by'            => 'in:due_date,priority,created_at,title',
            'sort_direction'     => 'in:asc,desc',
            'visible_columns'    => 'array',
            'visible_columns.*'  => 'exists:task_statuses,id',
            'collapsed_columns'  => 'array',
            'collapsed_columns.*'=> 'exists:task_statuses,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        DB::table('board_settings')->updateOrInsert(
            [
                'workspace_id' => $workspace->id,
                'user_id'      => $request->user()->id
            ],
            [
                'settings'     => json_encode($data),
                'updated_at'   => now(),
                'created_at'   => now()
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Board settings updated',
            'data'    => $data
        ]);
    }
}
