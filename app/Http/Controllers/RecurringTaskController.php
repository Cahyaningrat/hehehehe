<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RecurringTask;
use App\Models\Workspace;
use App\Services\RecurringTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RecurringTaskController extends Controller
{
    public function __construct(
        private RecurringTaskService $recurringService
    ) {}

    public function index(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $recurringTasks = $workspace->recurringTasks()
            ->with(['status', 'priority', 'creator'])
            ->when($request->active_only, fn($q) => $q->where('is_active', true))
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $recurringTasks
        ]);
    }

    public function store(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('create', [RecurringTask::class, $workspace])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status_id' => 'required|exists:task_statuses,id',
            'priority_id' => 'nullable|exists:task_priorities,id',
            'recurrence_type' => 'required|in:daily,weekly,monthly,yearly,custom',
            'interval' => 'integer|min:1',
            'days' => 'array|required_if:recurrence_type,weekly',
            'day' => 'integer|required_if:recurrence_type,monthly,yearly',
            'month' => 'integer|required_if:recurrence_type,yearly',
            'cron_expression' => 'required_if:recurrence_type,custom',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'occurrences' => 'nullable|integer|min:1',
            'estimated_hours' => 'nullable|integer',
            'assignees' => 'array',
            'assignees.*' => 'exists:users,id',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $recurringTask = $this->recurringService->createRecurringTask(
            $workspace,
            $validator->validated(),
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Recurring task created successfully',
            'data' => $recurringTask
        ], 201);
    }

    public function show(Request $request, RecurringTask $recurringTask): JsonResponse
    {
        if (!$request->user()->can('view', $recurringTask)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $recurringTask->load(['status', 'priority', 'creator', 'generatedTasks']);
        $upcoming = $this->recurringService->getUpcomingOccurrences($recurringTask, 10);

        return response()->json([
            'success' => true,
            'data' => [
                'recurring_task' => $recurringTask,
                'upcoming_occurrences' => $upcoming
            ]
        ]);
    }

    public function update(Request $request, RecurringTask $recurringTask): JsonResponse
    {
        if (!$request->user()->can('update', $recurringTask)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'status_id' => 'exists:task_statuses,id',
            'priority_id' => 'nullable|exists:task_priorities,id',
            'end_date' => 'nullable|date',
            'occurrences' => 'nullable|integer|min:1',
            'assignees' => 'array',
            'assignees.*' => 'exists:users,id',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $recurringTask = $this->recurringService->updateRecurringTask(
            $recurringTask,
            $validator->validated(),
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Recurring task updated successfully',
            'data' => $recurringTask
        ]);
    }

    public function destroy(Request $request, RecurringTask $recurringTask): JsonResponse
    {
        if (!$request->user()->can('delete', $recurringTask)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'delete_tasks' => 'boolean'
        ]);

        $this->recurringService->deleteRecurringTask(
            $recurringTask,
            $request->user(),
            $validator->validated()['delete_tasks'] ?? false
        );

        return response()->json([
            'success' => true,
            'message' => 'Recurring task deleted successfully'
        ]);
    }

    public function pause(Request $request, RecurringTask $recurringTask): JsonResponse
    {
        if (!$request->user()->can('update', $recurringTask)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $recurringTask = $this->recurringService->pause($recurringTask, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Recurring task paused'
        ]);
    }

    public function resume(Request $request, RecurringTask $recurringTask): JsonResponse
    {
        if (!$request->user()->can('update', $recurringTask)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $recurringTask = $this->recurringService->resume($recurringTask, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Recurring task resumed'
        ]);
    }

    public function generate(Request $request, RecurringTask $recurringTask): JsonResponse
    {
        if (!$request->user()->can('update', $recurringTask)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $tasks = $this->recurringService->generateTasks($recurringTask);

        return response()->json([
            'success' => true,
            'message' => count($tasks) . ' task(s) generated',
            'data' => $tasks
        ]);
    }
}