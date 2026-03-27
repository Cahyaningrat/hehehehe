<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'workspace_id',
        'type',
        'data',
        'read_at',
        'sent_at',
        'channel',
        'status',
        'retry_count',
        'failure_reason'
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
        'sent_at' => 'datetime',
        'retry_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Accessors
    public function getIsReadAttribute()
    {
        return !is_null($this->read_at);
    }

    public function getFormattedDateAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getMessageAttribute()
    {
        // Format message based on type
        switch ($this->type) {
            case 'task_assigned':
                return 'You have been assigned to task: ' . ($this->data['task_title'] ?? '');
            case 'comment_mentioned':
                return 'You were mentioned in a comment by ' . ($this->data['user_name'] ?? 'Someone');
            case 'due_date_reminder':
                return 'Task "' . ($this->data['task_title'] ?? '') . '" is due soon';
            default:
                return $this->data['message'] ?? 'New notification';
        }
    }

    public function getIconAttribute()
    {
        $icons = [
            'task_assigned' => 'user-plus',
            'comment_mentioned' => 'at-sign',
            'due_date_reminder' => 'clock',
            'status_changed' => 'refresh-cw',
            'task_completed' => 'check-circle'
        ];

        return $icons[$this->type] ?? 'bell';
    }

    public function getColorAttribute()
    {
        $colors = [
            'task_assigned' => 'blue',
            'comment_mentioned' => 'purple',
            'due_date_reminder' => 'yellow',
            'status_changed' => 'green',
            'task_completed' => 'emerald'
        ];

        return $colors[$this->type] ?? 'gray';
    }

    // Methods
    public function markAsRead()
    {
        $this->read_at = now();
        $this->status = 'read';
        $this->save();
    }

    public function markAsSent()
    {
        $this->sent_at = now();
        $this->status = 'sent';
        $this->save();
    }

    public function markAsFailed($reason)
    {
        $this->status = 'failed';
        $this->failure_reason = $reason;
        $this->save();
    }
}