<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskAssignment extends Model
{
    use HasFactory;

    protected $table = 'task_assignments';

    protected $fillable = [
        'task_id',
        'user_id',
        'assigned_by',
        'role',
        'is_primary',
        'assigned_at',
        'unassigned_at'
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'assigned_at' => 'datetime',
        'unassigned_at' => 'datetime',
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

    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('unassigned_at');
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    // Accessors
    public function getIsActiveAttribute()
    {
        return is_null($this->unassigned_at);
    }

    public function getAssignmentDurationAttribute()
    {
        if (!$this->assigned_at) {
            return null;
        }

        $end = $this->unassigned_at ?? now();
        return $this->assigned_at->diffInHours($end);
    }
}