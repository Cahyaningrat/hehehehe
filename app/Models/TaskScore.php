<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskScore extends Model
{
    use HasFactory;

    protected $table = 'task_scores';

    protected $fillable = [
        'task_id',
        'urgency_score',
        'importance_score',
        'complexity_score',
        'dependency_score',
        'freshness_score',
        'final_score',
        'score_components',
        'calculated_at'
    ];

    protected $casts = [
        'score_components' => 'array',
        'urgency_score' => 'decimal:2',
        'importance_score' => 'decimal:2',
        'complexity_score' => 'decimal:2',
        'dependency_score' => 'decimal:2',
        'freshness_score' => 'decimal:2',
        'final_score' => 'decimal:2',
        'calculated_at' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    // Scopes
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('calculated_at', $date);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('calculated_at', today());
    }

    // Accessors
    public function getScoreBreakdownAttribute()
    {
        return [
            'Urgency' => $this->urgency_score . '%',
            'Importance' => $this->importance_score . '%',
            'Complexity' => $this->complexity_score . '%',
            'Dependency' => $this->dependency_score . '%',
            'Freshness' => $this->freshness_score . '%'
        ];
    }

    public function getPriorityLevelAttribute()
    {
        if ($this->final_score >= 80) {
            return 'Critical';
        } elseif ($this->final_score >= 60) {
            return 'High';
        } elseif ($this->final_score >= 40) {
            return 'Medium';
        } elseif ($this->final_score >= 20) {
            return 'Low';
        }

        return 'Very Low';
    }
}