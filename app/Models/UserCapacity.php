<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCapacity extends Model
{
    use HasFactory;

    protected $table = 'user_capacities';

    protected $fillable = [
        'user_id',
        'workspace_id',
        'date',
        'daily_capacity_hours',
        'allocated_hours',
        'focus_tags',
        'blocked_slots',
        'completed_tasks',
        'focus_score'
    ];

    protected $casts = [
        'date' => 'date',
        'daily_capacity_hours' => 'integer',
        'allocated_hours' => 'integer',
        'focus_tags' => 'array',
        'blocked_slots' => 'array',
        'completed_tasks' => 'integer',
        'focus_score' => 'decimal:2',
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
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeAvailable($query)
    {
        return $query->whereRaw('allocated_hours < daily_capacity_hours');
    }

    // Accessors
    public function getAvailableHoursAttribute()
    {
        return max(0, $this->daily_capacity_hours - $this->allocated_hours);
    }

    public function getUtilizationRateAttribute()
    {
        if ($this->daily_capacity_hours == 0) {
            return 0;
        }

        return round(($this->allocated_hours / $this->daily_capacity_hours) * 100, 2);
    }

    public function getIsOverutilizedAttribute()
    {
        return $this->allocated_hours > $this->daily_capacity_hours;
    }

    // Methods
    public function allocateHours($hours)
    {
        $this->allocated_hours += $hours;
        $this->save();
    }

    public function deallocateHours($hours)
    {
        $this->allocated_hours = max(0, $this->allocated_hours - $hours);
        $this->save();
    }

    public function canAllocate($hours)
    {
        return ($this->allocated_hours + $hours) <= $this->daily_capacity_hours;
    }

    public function addBlockedSlot($start, $end, $reason = null)
    {
        $slots = $this->blocked_slots ?? [];
        $slots[] = [
            'start' => $start,
            'end' => $end,
            'reason' => $reason
        ];
        
        $this->blocked_slots = $slots;
        $this->save();
    }

    public function removeBlockedSlot($index)
    {
        $slots = $this->blocked_slots ?? [];
        if (isset($slots[$index])) {
            unset($slots[$index]);
            $this->blocked_slots = array_values($slots);
            $this->save();
        }
    }
}