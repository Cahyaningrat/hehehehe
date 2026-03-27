<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'name',
        'color',
        'icon',
        'order',
        'is_default',
        'is_completed',
        'type',
        'rules'
    ];

    protected $casts = [
        'rules' => 'array',
        'is_default' => 'boolean',
        'is_completed' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'status_id');
    }

    public function recurringTasks()
    {
        return $this->hasMany(RecurringTask::class, 'status_id');
    }

    // Scopes
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    public function scopeInProgress($query)
    {
        return $query->where('type', 'in_progress');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    // Accessors
    public function getFormattedColorAttribute()
    {
        return $this->color ?? '#6B7280';
    }

    public function getIsTodoAttribute()
    {
        return $this->type === 'todo';
    }

    public function getIsReviewAttribute()
    {
        return $this->type === 'review';
    }

    // Methods
    public function makeDefault()
    {
        // Remove default from other statuses
        $this->workspace->taskStatuses()->where('is_default', true)->update(['is_default' => false]);
        
        $this->is_default = true;
        $this->save();
    }
}