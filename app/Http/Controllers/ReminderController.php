<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reminder;
use App\Models\Task;
use App\Services\ReminderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReminderController extends Controller
{
    public function __construct(
        private ReminderService $reminderService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'from_date', 'to_date']);

        $reminders = $this->reminderService->getUserReminders(
            $request->user(),
            $filters
        );

        return response()->json([
            'success' => true,
            'data' => $reminders
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'task_id' => 'required|exists:tasks,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'remind_at' => 'required|date|after:now',
            'reminder_type' => 'in:absolute_time,before_due,recurring',
            'recurrence_rule' => 'required_if:reminder_type,recurring|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $task = Task::findOrFail($request->task_id);

        if (!$request->user()->can('view', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $reminder = $this->reminderService->createReminder(
            $validator->validated(),
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Reminder created successfully',
            'data' => $reminder
        ], 201);
    }

    public function update(Request $request, Reminder $reminder): JsonResponse
    {
        if (!$request->user()->can('update', $reminder)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'remind_at' => 'date|after:now',
            'reminder_type' => 'in:absolute_time,before_due,recurring',
            'recurrence_rule' => 'array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $reminder = $this->reminderService->updateReminder(
            $reminder,
            $validator->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Reminder updated successfully',
            'data' => $reminder
        ]);
    }

    public function destroy(Request $request, Reminder $reminder): JsonResponse
    {
        if (!$request->user()->can('delete', $reminder)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $reminder->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reminder deleted successfully'
        ]);
    }

    public function snooze(Request $request, Reminder $reminder): JsonResponse
    {
        if (!$request->user()->can('update', $reminder)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'minutes' => 'required|integer|min:5|max:1440'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $reminder = $this->reminderService->snoozeReminder(
            $reminder,
            $request->minutes
        );

        return response()->json([
            'success' => true,
            'message' => "Reminder snoozed for {$request->minutes} minutes",
            'data' => $reminder
        ]);
    }

    public function dismiss(Request $request, Reminder $reminder): JsonResponse
    {
        if (!$request->user()->can('update', $reminder)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $reminder = $this->reminderService->dismissReminder($reminder);

        return response()->json([
            'success' => true,
            'message' => 'Reminder dismissed'
        ]);
    }

    public function createDueReminder(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('view', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'minutes_before' => 'integer|min:5|max:10080'
        ]);

        if (!$task->due_date) {
            return response()->json([
                'success' => false,
                'message' => 'Task has no due date'
            ], 400);
        }

        $reminder = $this->reminderService->createDueDateReminder(
            $task,
            $request->user(),
            $request->minutes_before ?? 60
        );

        return response()->json([
            'success' => true,
            'message' => 'Due date reminder created',
            'data' => $reminder
        ]);
    }
}