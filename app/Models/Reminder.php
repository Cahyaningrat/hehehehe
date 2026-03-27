<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'title',
        'description',
        'remind_at',
        'reminder_type',
        'recurrence_rule',
        'is_sent',
        'sent_at',
        'is_dismissed',
        'dismissed_at'
    ];

    protected $casts = [
        'recurrence_rule' => 'array',
        'remind_at' => 'datetime',
        'sent_at' => 'datetime',
        'dismissed_at' => 'datetime',
        'is_sent' => 'boolean',
        'is_dismissed' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('remind_at', '>', now())
                     ->where('is_sent', false)
                     ->where('is_dismissed', false);
    }

    public function scopeDue($query)
    {
        return $query->where('remind_at', '<=', now())
                     ->where('is_sent', false)
                     ->where('is_dismissed', false);
    }

    public function scopeSent($query)
    {
        return $query->where('is_sent', true);
    }

    public function scopeForTask($query, $taskId)
    {
        return $query->where('task_id', $taskId);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Accessors
    public function getIsOverdueAttribute()
    {
        return !$this->is_sent && !$this->is_dismissed && $this->remind_at->isPast();
    }

    public function getTimeUntilAttribute()
    {
        return now()->diffForHumans($this->remind_at, [
            'syntax' => \Carbon\CarbonInterface::DIFF_RELATIVE_TO_NOW
        ]);
    }

    public function getRecurrenceTextAttribute()
    {
        if (!$this->recurrence_rule) {
            return null;
        }

        $rule = $this->recurrence_rule;
        switch ($rule['type'] ?? null) {
            case 'daily':
                return 'Every day';
            case 'weekly':
                return 'Every week on ' . ($rule['day'] ?? 'the same day');
            case 'monthly':
                return 'Every month on day ' . ($rule['day'] ?? 'the same date');
            default:
                return 'Recurring';
        }
    }

    // Methods
    public function markAsSent()
    {
        $this->is_sent = true;
        $this->sent_at = now();
        $this->save();
    }

    public function dismiss()
    {
        $this->is_dismissed = true;
        $this->dismissed_at = now();
        $this->save();
    }

    public function snooze($minutes)
    {
        $this->remind_at = now()->addMinutes($minutes);
        $this->is_sent = false;
        $this->sent_at = null;
        $this->save();
    }

    public function createNextRecurrence()
    {
        if (!$this->recurrence_rule || $this->reminder_type !== 'recurring') {
            return null;
        }

        $nextDate = $this->calculateNextDate();
        if (!$nextDate) {
            return null;
        }

        return $this->replicate()->fill([
            'remind_at' => $nextDate,
            'is_sent' => false,
            'sent_at' => null,
            'is_dismissed' => false,
            'dismissed_at' => null
        ])->save();
    }

    protected function calculateNextDate()
    {
        // Implementation of next date calculation based on recurrence rule
        $rule = $this->recurrence_rule;
        
        switch ($rule['type'] ?? null) {
            case 'daily':
                return $this->remind_at->addDay();
            case 'weekly':
                return $this->remind_at->addWeek();
            case 'monthly':
                return $this->remind_at->addMonth();
            default:
                return null;
        }
    }
}