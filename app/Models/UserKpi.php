<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserKpi extends Model
{
    use HasFactory;

    protected $table = 'user_kpis';

    protected $fillable = [
        'user_id',
        'workspace_id',
        'period',
        'tasks_assigned',
        'tasks_completed',
        'tasks_overdue',
        'completion_rate',
        'estimated_hours',
        'actual_hours',
        'accuracy_rate',
        'reopened_tasks',
        'quality_score',
        'context_switches',
        'focus_score',
        'comments_made',
        'tasks_reviewed',
        'collaboration_score',
        'overall_score',
        'detailed_metrics'
    ];

    protected $casts = [
        'period' => 'date',
        'completion_rate' => 'decimal:2',
        'accuracy_rate' => 'decimal:2',
        'quality_score' => 'decimal:2',
        'focus_score' => 'decimal:2',
        'collaboration_score' => 'decimal:2',
        'overall_score' => 'decimal:2',
        'detailed_metrics' => 'array',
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
    public function scopeForPeriod($query, $period)
    {
        return $query->whereDate('period', $period);
    }

    public function scopeThisWeek($query)
    {
        return $query->whereDate('period', now()->startOfWeek());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereDate('period', now()->startOfMonth());
    }

    public function scopeTopPerformers($query, $limit = 10)
    {
        return $query->orderBy('overall_score', 'desc')->limit($limit);
    }

    // Accessors
    public function getProductivityAttribute()
    {
        return [
            'assigned' => $this->tasks_assigned,
            'completed' => $this->tasks_completed,
            'overdue' => $this->tasks_overdue,
            'completion_rate' => $this->completion_rate . '%'
        ];
    }

    public function getEfficiencyAttribute()
    {
        return [
            'estimated' => $this->estimated_hours,
            'actual' => $this->actual_hours,
            'accuracy' => $this->accuracy_rate . '%'
        ];
    }

    public function getQualityAttribute()
    {
        return [
            'reopened' => $this->reopened_tasks,
            'score' => $this->quality_score . '%'
        ];
    }

    public function getFocusAttribute()
    {
        return [
            'context_switches' => $this->context_switches,
            'score' => $this->focus_score . '%'
        ];
    }

    public function getCollaborationAttribute()
    {
        return [
            'comments' => $this->comments_made,
            'reviews' => $this->tasks_reviewed,
            'score' => $this->collaboration_score . '%'
        ];
    }

    // Methods
    public static function calculateForUser($userId, $workspaceId, $period)
    {
        // Implementation of KPI calculation
        // This would aggregate data from various sources
    }
}