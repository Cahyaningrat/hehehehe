<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Workspace extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'owner_id',
        'is_active',
        'settings',
        'max_users',
        'plan',
        'timezone',      // Added
        'work_start',    // Added
        'work_end',      // Added
        'work_days',     // Added
    ];

    protected $casts = [
        'settings' => 'array',
        'work_days' => 'array',  // Cast work_days to array
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $attributes = [
        'timezone' => 'Asia/Jakarta',
        'work_start' => '09:00',
        'work_end' => '17:00',
        'work_days' => '["Mon","Tue","Wed","Thu","Fri"]',
        'is_active' => true,
        'max_users' => 100,
        'plan' => 'free'
    ];

    // Relationships
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'workspace_user')
                    ->withPivot('role_id', 'status', 'joined_at', 'invited_at', 'settings')
                    ->withTimestamps();
    }

    public function activeUsers()
    {
        return $this->belongsToMany(User::class, 'workspace_user')
                    ->wherePivot('status', 'active')
                    ->withTimestamps();
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }

    public function taskStatuses()
    {
        return $this->hasMany(TaskStatus::class);
    }

    public function taskPriorities()
    {
        return $this->hasMany(TaskPriority::class);
    }

    public function tags()
    {
        return $this->hasMany(Tag::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function userCapacities()
    {
        return $this->hasMany(UserCapacity::class);
    }

    public function userKpis()
    {
        return $this->hasMany(UserKpi::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function recurringTasks()
    {
        return $this->hasMany(RecurringTask::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByPlan($query, $plan)
    {
        return $query->where('plan', $plan);
    }

    // Accessors
    public function getLogoUrlAttribute()
    {
        return $this->logo 
            ? asset('storage/' . $this->logo)  // Fixed path
            : null;
    }

    public function getTotalUsersAttribute()
    {
        return $this->users()->count();
    }

    public function getAvailableSlotsAttribute()
    {
        return max(0, $this->max_users - $this->total_users);
    }

    public function getWorkDaysFormattedAttribute()
    {
        $dayNames = [
            'Mon' => 'Monday',
            'Tue' => 'Tuesday',
            'Wed' => 'Wednesday',
            'Thu' => 'Thursday',
            'Fri' => 'Friday',
            'Sat' => 'Saturday',
            'Sun' => 'Sunday',
        ];
        
        $days = $this->work_days ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
        
        return collect($days)->map(function ($day) use ($dayNames) {
            return $dayNames[$day] ?? $day;
        })->implode(', ');
    }

    public function getWorkDaysShortAttribute()
    {
        $days = $this->work_days ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
        return implode(', ', $days);
    }

    // Methods
    public function isOwner(User $user)
    {
        return $this->owner_id === $user->id;
    }

    public function hasUser(User $user)
    {
        return $this->users()->where('user_id', $user->id)->exists();
    }

    public function getUserRole(User $user)
    {
        $workspaceUser = $this->users()
            ->where('user_id', $user->id)
            ->first();

        return $workspaceUser ? $workspaceUser->pivot->role : null;
    }

    public function canAddUser()
    {
        return $this->total_users < $this->max_users;
    }

    public function isWorkDay($dayOfWeek)
    {
        $workDays = $this->work_days ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
        $dayMap = [
            'Monday' => 'Mon',
            'Tuesday' => 'Tue',
            'Wednesday' => 'Wed',
            'Thursday' => 'Thu',
            'Friday' => 'Fri',
            'Saturday' => 'Sat',
            'Sunday' => 'Sun'
        ];
        
        $day = $dayMap[$dayOfWeek] ?? substr($dayOfWeek, 0, 3);
        return in_array($day, $workDays);
    }

    public function isWithinWorkHours($time)
    {
        $start = strtotime($this->work_start ?? '09:00');
        $end = strtotime($this->work_end ?? '17:00');
        $check = strtotime($time);
        
        return $check >= $start && $check <= $end;
    }

    public function getWorkingHoursInMinutes()
    {
        $start = strtotime($this->work_start ?? '09:00');
        $end = strtotime($this->work_end ?? '17:00');
        
        return ($end - $start) / 60;
    }

    // Boot method untuk set default values
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($workspace) {
            if (empty($workspace->timezone)) {
                $workspace->timezone = 'Asia/Jakarta';
            }
            if (empty($workspace->work_start)) {
                $workspace->work_start = '09:00';
            }
            if (empty($workspace->work_end)) {
                $workspace->work_end = '17:00';
            }
            if (empty($workspace->work_days)) {
                $workspace->work_days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
            }
        });
    }
}