<?php

namespace App\Services;

use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ReminderService
{
    private const TYPE_ABSOLUTE = 'absolute_time';
    private const TYPE_RECURRING = 'recurring';

    private const STATUS_PENDING = 'pending';
    private const STATUS_SENT = 'sent';

    private const CHANNEL_IN_APP = 'in_app';
    private const NOTIFICATION_TYPE = 'task_reminder';

    /**
     * Create new reminder
     */
    public function create(array $data, User $user): Reminder
    {
        return DB::transaction(function () use ($data, $user) {

            $reminder = Reminder::create([
                'task_id'         => $data['task_id'],
                'user_id'         => $user->id,
                'title'           => $data['title'],
                'description'     => $data['description'] ?? null,
                'remind_at'       => $data['remind_at'],
                'reminder_type'   => $data['reminder_type'] ?? self::TYPE_ABSOLUTE,
                'recurrence_rule' => $data['recurrence_rule'] ?? null,
            ]);

            $this->schedule($reminder);

            return $reminder;
        });
    }

    /**
     * Update existing reminder
     */
    public function update(Reminder $reminder, array $data): Reminder
    {
        $reminder->update($data);

        $this->schedule($reminder);

        return $reminder->fresh();
    }

    /**
     * Process all due reminders
     */
    public function processDue(): int
    {
        $processed = 0;

        Reminder::query()
            ->due()
            ->with(['task']) // relasi task
            ->orderBy('id')
            ->chunk(100, function ($reminders) use (&$processed) {

                foreach ($reminders as $reminder) {

                    if (!$reminder instanceof Reminder) {
                        continue;
                    }

                    DB::transaction(function () use ($reminder) {

                        $this->deliver($reminder);

                        $reminder->markAsSent();

                        if ($this->isRecurring($reminder)) {
                            $reminder->createNextRecurrence();
                        }
                    });

                    $processed++;
                }
            });

        return $processed;
    }

    /**
     * Deliver reminder notification
     */
    protected function deliver(Reminder $reminder): void
    {
        $notificationData = $this->buildNotificationPayload($reminder);

        Notification::create([
            'user_id'      => $reminder->user_id,
            'workspace_id' => $reminder->task->workspace_id,
            'type'         => self::NOTIFICATION_TYPE,
            'data'         => $notificationData,
            'channel'      => self::CHANNEL_IN_APP,
            'status'       => self::STATUS_SENT,
            'sent_at'      => now(),
        ]);

        // Future improvement:
        // dispatch(new SendReminderJob($reminder));
    }

    /**
     * Build notification payload
     */
    protected function buildNotificationPayload(Reminder $reminder): array
    {
        $task = $reminder->task;

        return [
            'reminder_id'   => $reminder->id,
            'task_id'       => $task->id,
            'task_title'    => $task->title,
            'task_number'   => $task->task_number,
            'reminder_title'=> $reminder->title,
            'reminder_time' => $reminder->remind_at->toDateTimeString(),
        ];
    }

    /**
     * Schedule reminder delivery (stub for queue system)
     */
    protected function schedule(Reminder $reminder): void
    {
        Log::info('Reminder scheduled', [
            'reminder_id' => $reminder->id,
            'remind_at'   => $reminder->remind_at,
        ]);

        // Future:
        // dispatch(new ScheduleReminderJob($reminder));
    }

    /**
     * Get reminders for user with filters
     */
    public function getForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = Reminder::query()
            ->where('user_id', $user->id)
            ->with('task');

        $this->applyFilters($query, $filters);

        return $query
            ->orderBy('remind_at')
            ->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Apply filters to reminder query
     */
    protected function applyFilters($query, array $filters): void
    {
        if (!empty($filters['status'])) {
            match ($filters['status']) {
                self::STATUS_PENDING => $query->pending(),
                self::STATUS_SENT    => $query->sent(),
                default              => null,
            };
        }

        if (!empty($filters['from_date'])) {
            $query->whereDate('remind_at', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $query->whereDate('remind_at', '<=', $filters['to_date']);
        }
    }

    /**
     * Snooze reminder
     */
    public function snooze(Reminder $reminder, int $minutes): Reminder
    {
        $reminder->snooze($minutes);

        $this->schedule($reminder);

        return $reminder->fresh();
    }

    /**
     * Dismiss reminder
     */
    public function dismiss(Reminder $reminder): Reminder
    {
        $reminder->dismiss();

        return $reminder->fresh();
    }

    /**
     * Create reminder based on task due date
     */
    public function createDueDateReminder(
        Task $task,
        User $user,
        int $minutesBefore = 60
    ): Reminder {

        if (!$task->due_date) {
            throw new RuntimeException('Cannot create due date reminder: task has no due date.');
        }

        return $this->create([
            'task_id'   => $task->id,
            'title'     => "Task Due: {$task->title}",
            'description' => "Task is due in {$minutesBefore} minutes",
            'remind_at' => $task->due_date->copy()->subMinutes($minutesBefore),
            'reminder_type' => self::TYPE_ABSOLUTE,
        ], $user);
    }

    /**
     * Check if reminder is recurring
     */
    protected function isRecurring(Reminder $reminder): bool
    {
        return $reminder->reminder_type === self::TYPE_RECURRING;
    }
}