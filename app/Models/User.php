<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Notifications\CustomResetPasswordNotification;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'timezone',
        'is_active',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    // Relationships
    public function socialAccounts()
    {
        return $this->hasMany(SocialAccount::class);
    }

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }

    public function ownedWorkspaces()
    {
        return $this->hasMany(Workspace::class, 'owner_id');
    }

    public function workspaces()
    {
        return $this->belongsToMany(Workspace::class, 'workspace_user')
                    ->withPivot('role_id', 'status', 'joined_at', 'invited_at', 'settings')
                    ->withTimestamps();
    }

    public function workspaceRoles()
    {
        return $this->belongsToMany(Role::class, 'workspace_user', 'user_id', 'role_id')
                    ->withPivot('workspace_id');
    }

    public function globalRoles()
    {
        return $this->belongsToMany(Role::class, 'role_user')
                    ->where('scope', 'global')
                    ->withTimestamps();
    }

    public function assignedTasks()
    {
        return $this->belongsToMany(Task::class, 'task_assignments')
                    ->withPivot('role', 'is_primary', 'assigned_by', 'assigned_at', 'unassigned_at')
                    ->withTimestamps();
    }

    public function primaryTasks()
    {
        return $this->belongsToMany(Task::class, 'task_assignments')
                    ->wherePivot('is_primary', true)
                    ->wherePivot('role', 'assignee')
                    ->withTimestamps();
    }

    public function createdTasks()
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function taskLogs()
    {
        return $this->hasMany(TaskLog::class);
    }

    public function capacities()
    {
        return $this->hasMany(UserCapacity::class);
    }

    public function kpis()
    {
        return $this->hasMany(UserKpi::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInWorkspace($query, $workspaceId)
    {
        return $query->whereHas('workspaces', function($q) use ($workspaceId) {
            $q->where('workspace_id', $workspaceId);
        });
    }

    // Accessors
    public function getAvatarUrlAttribute()
    {
        return $this->avatar 
            ? asset('storage/avatars/' . $this->avatar) 
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }

    public function getIsOnlineAttribute()
    {
        return $this->sessions()->where('last_activity', '>', now()->subMinutes(5))->exists();
    }

    // Methods
    public function hasPermission($permission, $workspaceId = null)
    {
        // Check global roles
        foreach ($this->globalRoles as $role) {
            if ($role->hasPermission($permission)) {
                return true;
            }
        }

        // Check workspace roles
        if ($workspaceId) {
            $workspaceUser = $this->workspaces()
                ->where('workspace_id', $workspaceId)
                ->first();

            if ($workspaceUser && $workspaceUser->pivot->role) {
                return $workspaceUser->pivot->role->hasPermission($permission);
            }
        }

        return false;
    }

    public function getCurrentWorkspace()
    {
        return session('current_workspace_id') 
            ? $this->workspaces()->find(session('current_workspace_id'))
            : $this->workspaces()->first();
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPasswordNotification($token, $this->email));
    }
}