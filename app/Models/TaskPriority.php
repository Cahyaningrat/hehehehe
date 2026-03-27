<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskPriority extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'name',
        'color',
        'icon',
        'level',
        'order',
        'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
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
        return $this->hasMany(Task::class, 'priority_id');
    }

    public function recurringTasks()
    {
        return $this->hasMany(RecurringTask::class, 'priority_id');
    }

    // Scopes
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', '>=', $level);
    }

    // Accessors
    public function getFormattedColorAttribute()
    {
        return $this->color ?? '#6B7280';
    }

    public function getLabelAttribute()
    {
        return $this->name . ' (' . $this->level . ')';
    }

    // Methods
    public function makeDefault()
    {
        // Remove default from other priorities
        $this->workspace->taskPriorities()->where('is_default', true)->update(['is_default' => false]);
        
        $this->is_default = true;
        $this->save();
    }
}