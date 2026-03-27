<?php

namespace App\Services;

use App\Models\RecurringTask;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Cron\CronExpression;

class RecurringTaskService
{
    /**
     * Create a recurring task
     */
    public function createRecurringTask(Workspace $workspace, array $data, User $creator): RecurringTask
    {
        return DB::transaction(function () use ($workspace, $data, $creator) {
            $recurringTask = RecurringTask::create([
                'workspace_id' => $workspace->id,
                'created_by' => $creator->id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'status_id' => $data['status_id'],
                'priority_id' => $data['priority_id'] ?? null,
                'recurrence_type' => $data['recurrence_type'],
                'recurrence_rule' => $this->buildRecurrenceRule($data),
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'] ?? null,
                'occurrences' => $data['occurrences'] ?? null,
                'task_template' => $this->buildTaskTemplate($data),
                'estimated_hours' => $data['estimated_hours'] ?? null,
                'assignees' => $data['assignees'] ?? [],
                'auto_assign' => $data['auto_assign'] ?? true,
                'is_active' => true
            ]);

            ActivityLog::create([
                'workspace_id' => $workspace->id,
                'user_id' => $creator->id,
                'log_name' => 'recurring_task',
                'description' => "Created recurring task: {$recurringTask->title}",
                'subject_type' => RecurringTask::class,
                'subject_id' => $recurringTask->id
            ]);

            return $recurringTask;
        });
    }

    /**
     * Build recurrence rule from data
     */
    protected function buildRecurrenceRule(array $data): array
    {
        $rule = [
            'type' => $data['recurrence_type']
        ];

        switch ($data['recurrence_type']) {
            case 'daily':
                $rule['interval'] = $data['interval'] ?? 1;
                break;
            
            case 'weekly':
                $rule['interval'] = $data['interval'] ?? 1;
                $rule['days'] = $data['days'] ?? [now()->dayOfWeek];
                break;
            
            case 'monthly':
                $rule['interval'] = $data['interval'] ?? 1;
                $rule['day'] = $data['day'] ?? now()->day;
                $rule['mode'] = $data['monthly_mode'] ?? 'day_of_month'; // day_of_month or day_of_week
                break;
            
            case 'yearly':
                $rule['month'] = $data['month'] ?? now()->month;
                $rule['day'] = $data['day'] ?? now()->day;
                break;
            
            case 'custom':
                $rule['cron'] = $data['cron_expression'] ?? '0 9 * * *';
                $rule['description'] = $data['cron_description'] ?? 'Custom schedule';
                break;
        }

        return $rule;
    }

    /**
     * Build task template from data
     */
    protected function buildTaskTemplate(array $data): array
    {
        return [
            'description' => $data['description'] ?? null,
            'status_id' => $data['status_id'],
            'priority_id' => $data['priority_id'] ?? null,
            'task_type' => $data['task_type'] ?? 'task',
            'estimated_hours' => $data['estimated_hours'] ?? null,
            'custom_fields' => $data['custom_fields'] ?? [],
            'tags' => $data['tags'] ?? []
        ];
    }

    /**
     * Update recurring task
     */
    public function updateRecurringTask(RecurringTask $recurringTask, array $data, User $updater): RecurringTask
    {
        $recurringTask->update([
            'title' => $data['title'] ?? $recurringTask->title,
            'description' => $data['description'] ?? $recurringTask->description,
            'status_id' => $data['status_id'] ?? $recurringTask->status_id,
            'priority_id' => $data['priority_id'] ?? $recurringTask->priority_id,
            'recurrence_rule' => isset($data['recurrence_type']) 
                ? $this->buildRecurrenceRule($data) 
                : $recurringTask->recurrence_rule,
            'end_date' => $data['end_date'] ?? $recurringTask->end_date,
            'occurrences' => $data['occurrences'] ?? $recurringTask->occurrences,
            'assignees' => $data['assignees'] ?? $recurringTask->assignees,
            'auto_assign' => $data['auto_assign'] ?? $recurringTask->auto_assign,
            'is_active' => $data['is_active'] ?? $recurringTask->is_active
        ]);

        ActivityLog::create([
            'workspace_id' => $recurringTask->workspace_id,
            'user_id' => $updater->id,
            'log_name' => 'recurring_task',
            'description' => "Updated recurring task: {$recurringTask->title}",
            'subject_type' => RecurringTask::class,
            'subject_id' => $recurringTask->id
        ]);

        return $recurringTask;
    }

    /**
     * Generate tasks from recurring schedule
     */
    public function generateTasks(RecurringTask $recurringTask): array
    {
        if (!$recurringTask->is_active) {
            return [];
        }

        $generated = [];
        $nextDate = $this->calculateNextDate($recurringTask);

        while ($nextDate && $this->shouldGenerate($recurringTask, $nextDate)) {
            $task = $this->createTaskFromRecurring($recurringTask, $nextDate);
            if ($task) {
                $generated[] = $task;
            }
            
            $recurringTask->generated_count++;
            $recurringTask->last_generated_at = now();
            $recurringTask->save();

            $nextDate = $this->calculateNextDate($recurringTask, $nextDate);
        }

        return $generated;
    }

    /**
     * Check if should generate task for date
     */
    protected function shouldGenerate(RecurringTask $recurringTask, Carbon $date): bool
    {
        // Check end date
        if ($recurringTask->end_date && $date->gt($recurringTask->end_date)) {
            return false;
        }

        // Check max occurrences
        if ($recurringTask->occurrences && $recurringTask->generated_count >= $recurringTask->occurrences) {
            return false;
        }

        // Don't generate if already exists
        $exists = Task::where('recurring_task_id', $recurringTask->id)
            ->whereDate('created_at', $date)
            ->exists();

        return !$exists;
    }

    /**
     * Calculate next date based on recurrence rule
     */
    protected function calculateNextDate(RecurringTask $recurringTask, ?Carbon $fromDate = null): ?Carbon
    {
        $fromDate = $fromDate ?? ($recurringTask->last_generated_at ?? $recurringTask->start_date);
        
        if (!$fromDate) {
            return null;
        }

        $rule = $recurringTask->recurrence_rule;
        
        switch ($recurringTask->recurrence_type) {
            case 'daily':
                return $fromDate->copy()->addDays($rule['interval'] ?? 1);
            
            case 'weekly':
                $nextDate = $fromDate->copy()->addWeeks($rule['interval'] ?? 1);
                // Adjust to specific day if specified
                if (isset($rule['days']) && !empty($rule['days'])) {
                    $targetDay = $rule['days'][0]; // Use first specified day
                    $nextDate = $nextDate->next($targetDay);
                }
                return $nextDate;
            
            case 'monthly':
                $nextDate = $fromDate->copy()->addMonths($rule['interval'] ?? 1);
                if (isset($rule['day'])) {
                    $nextDate->day = min($rule['day'], $nextDate->daysInMonth);
                }
                return $nextDate;
            
            case 'yearly':
                return $fromDate->copy()->addYear();
            
            case 'custom':
                if (isset($rule['cron'])) {
                    $cron = new CronExpression($rule['cron']);
                    return Carbon::instance($cron->getNextRunDate($fromDate));
                }
                return null;
            
            default:
                return null;
        }
    }

    /**
     * Create a task from recurring template
     */
    protected function createTaskFromRecurring(RecurringTask $recurringTask, Carbon $date): ?Task
    {
        return DB::transaction(function () use ($recurringTask, $date) {
            $template = $recurringTask->task_template;
            
            $task = Task::create([
                'task_number' => $this->generateTaskNumber($recurringTask->workspace),
                'workspace_id' => $recurringTask->workspace_id,
                'title' => $this->generateTaskTitle($recurringTask, $date),
                'description' => $template['description'] ?? null,
                'status_id' => $template['status_id'],
                'priority_id' => $template['priority_id'] ?? null,
                'created_by' => $recurringTask->created_by,
                'estimated_hours' => $template['estimated_hours'] ?? $recurringTask->estimated_hours,
                'due_date' => $date,
                'task_type' => $template['task_type'] ?? 'task',
                'custom_fields' => $template['custom_fields'] ?? [],
                'recurring_task_id' => $recurringTask->id
            ]);

            // Add tags
            if (!empty($template['tags'])) {
                $task->tags()->sync($template['tags']);
            }

            // Assign users
            if ($recurringTask->auto_assign && !empty($recurringTask->assignees)) {
                foreach ($recurringTask->assignees as $userId) {
                    $task->assignTo(User::find($userId));
                }
            }

            return $task;
        });
    }

    /**
     * Generate task title with date
     */
    protected function generateTaskTitle(RecurringTask $recurringTask, Carbon $date): string
    {
        $title = $recurringTask->title;
        
        // Replace placeholders
        $replacements = [
            '{date}' => $date->format('Y-m-d'),
            '{day}' => $date->format('l'),
            '{week}' => $date->weekOfYear,
            '{month}' => $date->format('F'),
            '{year}' => $date->format('Y')
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $title);
    }

    /**
     * Generate task number
     */
    protected function generateTaskNumber(Workspace $workspace): string
    {
        $prefix = 'R';
        $year = now()->format('Y');
        
        $lastTask = Task::where('workspace_id', $workspace->id)
            ->whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastTask && preg_match('/-(\d+)$/', $lastTask->task_number, $matches)) {
            $number = intval($matches[1]) + 1;
        } else {
            $number = 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $year, $number);
    }

    /**
     * Get upcoming occurrences
     */
    public function getUpcomingOccurrences(RecurringTask $recurringTask, int $limit = 10): array
    {
        $occurrences = [];
        $nextDate = $this->calculateNextDate($recurringTask, $recurringTask->last_generated_at ?? $recurringTask->start_date);
        
        while (count($occurrences) < $limit && $nextDate) {
            if (!$recurringTask->end_date || $nextDate->lte($recurringTask->end_date)) {
                $occurrences[] = [
                    'date' => $nextDate->format('Y-m-d'),
                    'formatted' => $nextDate->format('M d, Y'),
                    'day' => $nextDate->format('l'),
                    'title' => $this->generateTaskTitle($recurringTask, $nextDate)
                ];
            }
            
            $nextDate = $this->calculateNextDate($recurringTask, $nextDate);
        }

        return $occurrences;
    }

    /**
     * Pause recurring task
     */
    public function pause(RecurringTask $recurringTask, User $user): RecurringTask
    {
        $recurringTask->update(['is_active' => false]);

        ActivityLog::create([
            'workspace_id' => $recurringTask->workspace_id,
            'user_id' => $user->id,
            'log_name' => 'recurring_task',
            'description' => "Paused recurring task: {$recurringTask->title}",
            'subject_type' => RecurringTask::class,
            'subject_id' => $recurringTask->id
        ]);

        return $recurringTask;
    }

    /**
     * Resume recurring task
     */
    public function resume(RecurringTask $recurringTask, User $user): RecurringTask
    {
        $recurringTask->update(['is_active' => true]);

        ActivityLog::create([
            'workspace_id' => $recurringTask->workspace_id,
            'user_id' => $user->id,
            'log_name' => 'recurring_task',
            'description' => "Resumed recurring task: {$recurringTask->title}",
            'subject_type' => RecurringTask::class,
            'subject_id' => $recurringTask->id
        ]);

        return $recurringTask;
    }

    /**
     * Delete recurring task and optionally its generated tasks
     */
    public function deleteRecurringTask(RecurringTask $recurringTask, User $user, bool $deleteTasks = false): bool
    {
        return DB::transaction(function () use ($recurringTask, $user, $deleteTasks) {
            if ($deleteTasks) {
                $recurringTask->generatedTasks()->delete();
            } else {
                // Detach generated tasks
                $recurringTask->generatedTasks()->update(['recurring_task_id' => null]);
            }

            ActivityLog::create([
                'workspace_id' => $recurringTask->workspace_id,
                'user_id' => $user->id,
                'log_name' => 'recurring_task',
                'description' => "Deleted recurring task: {$recurringTask->title}",
                'subject_type' => RecurringTask::class,
                'subject_id' => $recurringTask->id
            ]);

            return $recurringTask->delete();
        });
    }
}