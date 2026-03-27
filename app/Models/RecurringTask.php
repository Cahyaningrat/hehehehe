<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecurringTask extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'recurring_tasks';

    protected $fillable = [
        'workspace_id',
        'created_by',
        'project_id',
        'title',
        'description',
        'status_id',
        'priority_id',
        'recurrence_type',
        'recurrence_rule',
        'start_date',
        'end_date',
        'occurrences',
        'task_template',
        'estimated_hours',
        'assignees', // JSON field yang menyimpan array user IDs
        'auto_assign',
        'is_active',
        'last_generated_at',
        'generated_count'
    ];

    protected $casts = [
        'recurrence_rule'   => 'array',
        'task_template'     => 'array',
        'assignees'         => 'array',
        'start_date'        => 'datetime',
        'end_date'          => 'datetime',
        'last_generated_at' => 'datetime',
        'auto_assign'       => 'boolean',
        'is_active'         => 'boolean',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
        'deleted_at'        => 'datetime'
    ];

    // ===================== RELATIONSHIPS =====================
    // TIDAK ADA RELASI assignees() DI SINI!

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function status()
    {
        return $this->belongsTo(TaskStatus::class, 'status_id');
    }

    public function priority()
    {
        return $this->belongsTo(TaskPriority::class, 'priority_id');
    }

    public function generatedTasks()
    {
        return $this->hasMany(Task::class, 'recurring_task_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // ===================== ACCESSORS & METHODS =====================

    /**
     * Get assignee IDs from JSON field
     */
    public function getAssigneeIdsAttribute()
    {
        return $this->assignees ?? [];
    }

    /**
     * Get assignee users as collection
     */
    public function getAssigneeUsersAttribute()
    {
        if (empty($this->assignees)) {
            return collect();
        }
        
        return User::whereIn('id', $this->assignees)->get();
    }

    /**
     * Get assignee list as string
     */
    public function getAssigneesListAttribute()
    {
        $userIds = $this->assignees ?? [];
        if (empty($userIds)) {
            return 'No assignees';
        }

        $users = User::whereIn('id', $userIds)->pluck('name')->toArray();
        return implode(', ', $users);
    }

    /**
     * Get assignees count
     */
    public function getAssigneesCountAttribute()
    {
        return is_array($this->assignees)
            ? count($this->assignees)
            : 0;
    }

    /**
     * Sync assignees from array of user IDs
     */
    public function syncAssignees(array $userIds)
    {
        $this->assignees = $userIds;
        $this->save();
        return $this;
    }

    /**
     * Add a single assignee
     */
    public function addAssignee($userId)
    {
        $currentAssignees = $this->assignees ?? [];
        if (!in_array($userId, $currentAssignees)) {
            $currentAssignees[] = $userId;
            $this->assignees = $currentAssignees;
            $this->save();
        }
        return $this;
    }

    /**
     * Remove a single assignee
     */
    public function removeAssignee($userId)
    {
        $currentAssignees = $this->assignees ?? [];
        $this->assignees = array_values(array_diff($currentAssignees, [$userId]));
        $this->save();
        return $this;
    }

    /**
     * Check if user is assigned
     */
    public function isAssignedTo($userId)
    {
        return in_array($userId, $this->assignees ?? []);
    }

    // ===================== SCOPES =====================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    public function scopeAssignedTo($query, $userId)
    {
        return $query->whereJsonContains('assignees', $userId);
    }

    // ===================== GENERATION METHODS =====================

    public function generateTask()
    {
        if (!$this->shouldGenerate()) {
            return null;
        }

        $taskData = array_merge($this->task_template, [
            'workspace_id' => $this->workspace_id,
            'created_by' => $this->created_by,
            'project_id' => $this->project_id,
            'title' => $this->title,
            'description' => $this->description,
            'status_id' => $this->status_id,
            'priority_id' => $this->priority_id,
            'estimated_hours' => $this->estimated_hours,
            'recurring_task_id' => $this->id
        ]);

        $task = Task::create($taskData);

        // ✅ GUNAKAN assignees DARI JSON FIELD
        if ($this->auto_assign && !empty($this->assignees)) {
            foreach ($this->assignees as $userId) {
                $user = User::find($userId);
                if ($user) {
                    $task->assignTo($user);
                }
            }
        }

        $this->generated_count++;
        $this->last_generated_at = now();
        $this->save();

        return $task;
    }

    protected function shouldGenerate()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->end_date && $this->end_date->isPast()) {
            return false;
        }

        if ($this->occurrences && $this->generated_count >= $this->occurrences) {
            return false;
        }

        $nextDate = $this->next_occurrence;
        return $nextDate && $nextDate->lte(now());
    }

    public function getNextOccurrenceAttribute()
    {
        if (!$this->is_active) {
            return null;
        }

        if ($this->end_date && $this->end_date->isPast()) {
            return null;
        }

        if ($this->occurrences && $this->generated_count >= $this->occurrences) {
            return null;
        }

        $lastDate = $this->last_generated_at ?? $this->start_date;
        return $this->calculateNextDate($lastDate);
    }

    protected function calculateNextDate($fromDate)
    {
        $fromDate = $fromDate instanceof \Carbon\Carbon ? $fromDate : \Carbon\Carbon::parse($fromDate);
        
        switch ($this->recurrence_type) {
            case 'daily':
                return $fromDate->addDay();
            case 'weekly':
                return $fromDate->addWeek();
            case 'monthly':
                return $fromDate->addMonth();
            case 'yearly':
                return $fromDate->addYear();
            default:
                return null;
        }
    }

    public function activate()
    {
        $this->is_active = true;
        $this->save();
    }

    public function deactivate()
    {
        $this->is_active = false;
        $this->save();
    }
}