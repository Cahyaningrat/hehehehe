<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'task_number', 'workspace_id', 'title', 'description', 'content',
        'status_id', 'priority_id', 'created_by', 'parent_id',
        'estimated_hours', 'actual_hours', 'story_points',
        'start_date', 'due_date', 'completed_at', 'archived_at',
        'progress', 'progress_type',
        'project_id', 'sprint_id',
        'task_type', 'privacy', 'custom_fields', 'dependencies',
        'score', 'order', 'end_date', 'assignee_id', // Tambahkan assignee_id
    ];

    protected $casts = [
        'start_date'    => 'datetime',
        'due_date'      => 'datetime',
        'end_date'      => 'datetime',
        'completed_at'  => 'datetime',
        'archived_at'   => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
        'deleted_at'    => 'datetime',
        'custom_fields' => 'array',
        'dependencies'  => 'array',
        'estimated_hours' => 'decimal:2',
        'actual_hours' => 'decimal:2',
        'story_points' => 'integer',
        'progress' => 'integer',
    ];

    /* ─────────────────────────────────────────
       SCOPES
    ───────────────────────────────────────── */

    /** Task aktif = belum diarsipkan */
    public function scopeRegular($query)
    {
        return $query->whereNull('archived_at');
    }

    /** Task diarsipkan */
    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    /** Overdue = due_date lewat & belum selesai */
    public function scopeOverdue($query)
    {
        return $query
            ->whereNotNull('due_date')
            ->where('due_date', '<', now())
            ->whereNull('completed_at')
            ->whereNull('archived_at');
    }

    /** Upcoming = due_date belum lewat */
    public function scopeUpcoming($query)
    {
        return $query
            ->whereNotNull('due_date')
            ->where('due_date', '>=', now())
            ->whereNull('archived_at');
    }

    /** Completed tasks */
    public function scopeCompleted($query)
    {
        return $query->whereNotNull('completed_at');
    }

    /** Incomplete tasks */
    public function scopeIncomplete($query)
    {
        return $query->whereNull('completed_at');
    }

    /** Tasks by priority */
    public function scopeByPriority($query, $priorityId)
    {
        return $query->where('priority_id', $priorityId);
    }

    /** Tasks by status */
    public function scopeByStatus($query, $statusId)
    {
        return $query->where('status_id', $statusId);
    }

    /** Tasks by assignee (single) */
    public function scopeByAssignee($query, $userId)
    {
        return $query->where('assignee_id', $userId);
    }

    /** Tasks by assignees (many-to-many) */
    public function scopeAssignedTo($query, $userId)
    {
        return $query->whereHas('assignees', function($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    /* ─────────────────────────────────────────
       RELATIONS
    ───────────────────────────────────────── */
    
    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function status()
    {
        return $this->belongsTo(TaskStatus::class, 'status_id');
    }

    public function priority()
    {
        return $this->belongsTo(TaskPriority::class, 'priority_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Single assignee (if task has direct assignee_id)
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function parent()
    {
        return $this->belongsTo(Task::class, 'parent_id');
    }

    public function subtasks()
    {
        return $this->hasMany(Task::class, 'parent_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * The users that are assigned to this task (many-to-many)
     */
    public function assignees()
    {
        return $this->belongsToMany(User::class, 'task_user', 'task_id', 'user_id')
                    ->withPivot('assigned_at')
                    ->withTimestamps();
    }

    public function activities()
    {
        return $this->hasMany(ActivityLog::class)->where('subject_type', Task::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'task_tag', 'task_id', 'tag_id')
                    ->withTimestamps();
    }

    /* ─────────────────────────────────────────
       ACCESSORS & MUTATORS
    ───────────────────────────────────────── */
    
    /**
     * Get formatted due date
     */
    public function getFormattedDueDateAttribute()
    {
        if (!$this->due_date) return null;
        return $this->due_date instanceof Carbon 
            ? $this->due_date->format('M d, Y') 
            : Carbon::parse($this->due_date)->format('M d, Y');
    }

    /**
     * Get formatted start date
     */
    public function getFormattedStartDateAttribute()
    {
        if (!$this->start_date) return null;
        return $this->start_date instanceof Carbon 
            ? $this->start_date->format('M d, Y') 
            : Carbon::parse($this->start_date)->format('M d, Y');
    }

    /**
     * Get formatted end date
     */
    public function getFormattedEndDateAttribute()
    {
        if (!$this->end_date) return null;
        return $this->end_date instanceof Carbon 
            ? $this->end_date->format('M d, Y') 
            : Carbon::parse($this->end_date)->format('M d, Y');
    }

    /**
     * Get due date for input field (Y-m-d format)
     */
    public function getDueDateForInputAttribute()
    {
        if (!$this->due_date) return null;
        return $this->due_date instanceof Carbon 
            ? $this->due_date->format('Y-m-d') 
            : Carbon::parse($this->due_date)->format('Y-m-d');
    }

    /**
     * Get status name
     */
    public function getStatusNameAttribute()
    {
        return $this->status?->name ?? '—';
    }

    /**
     * Get priority name
     */
    public function getPriorityNameAttribute()
    {
        return $this->priority?->name ?? '—';
    }

    /**
     * Get project name
     */
    public function getProjectNameAttribute()
    {
        return $this->project?->name ?? '—';
    }

    /**
     * Get assignee name (single)
     */
    public function getAssigneeNameAttribute()
    {
        return $this->assignee?->name ?? '—';
    }

    /**
     * Get assigned users names (many)
     */
    public function getAssignedNamesAttribute()
    {
        return $this->assignees->pluck('name')->implode(', ');
    }

    /**
     * Get first assignee (from many-to-many)
     */
    public function getFirstAssigneeAttribute()
    {
        return $this->assignees->first();
    }

    /* ─────────────────────────────────────────
       HELPERS
    ───────────────────────────────────────── */
    
    /**
     * Check if task is overdue
     */
    public function isOverdue(): bool
    {
        return $this->due_date 
            && $this->due_date instanceof Carbon
            && $this->due_date->isPast() 
            && is_null($this->completed_at);
    }

    /**
     * Check if task is completed
     */
    public function isCompleted(): bool
    {
        return !is_null($this->completed_at);
    }

    /**
     * Check if task is archived
     */
    public function isArchived(): bool
    {
        return !is_null($this->archived_at);
    }

    /**
     * Check if task has subtasks
     */
    public function hasSubtasks(): bool
    {
        return $this->subtasks()->count() > 0;
    }

    /**
     * Get task progress percentage
     */
    public function getProgressPercentage(): int
    {
        if ($this->isCompleted()) return 100;
        return $this->progress ?? 0;
    }

    /**
     * Archive task
     */
    public function archive(): void
    {
        $this->update(['archived_at' => now()]);
    }

    /**
     * Unarchive task
     */
    public function unarchive(): void
    {
        $this->update(['archived_at' => null]);
    }

    /**
     * Mark as completed
     */
    public function markAsCompleted(): void
    {
        $this->update(['completed_at' => now()]);
    }

    /**
     * Mark as incomplete
     */
    public function markAsIncomplete(): void
    {
        $this->update(['completed_at' => null]);
    }

    /**
     * Toggle complete status
     */
    public function toggleComplete(): bool
    {
        if ($this->isCompleted()) {
            $this->markAsIncomplete();
            return false;
        } else {
            $this->markAsCompleted();
            return true;
        }
    }

    /**
     * Get time remaining until due date
     */
    public function getTimeRemainingAttribute()
    {
        if (!$this->due_date || $this->isCompleted()) return null;
        
        $dueDate = $this->due_date instanceof Carbon ? $this->due_date : Carbon::parse($this->due_date);
        $now = now();
        
        if ($dueDate->isPast()) {
            return 'Overdue';
        }
        
        $days = $dueDate->diffInDays($now);
        if ($days == 0) {
            $hours = $dueDate->diffInHours($now);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' left';
        }
        
        return $days . ' day' . ($days > 1 ? 's' : '') . ' left';
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate task number when creating
        static::creating(function ($task) {
            if (empty($task->task_number) && $task->workspace_id) {
                $task->task_number = 'TASK-' . strtoupper(uniqid());
            }
        });
    }
}