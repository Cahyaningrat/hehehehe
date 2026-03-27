<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'workspace_id',
        'user_id',
        'name',
        'description',
        'color',        // blue | teal | yellow | purple | pink | green
        'type',         // personal | team
        'status',       // active | on_hold | completed | archived
        'start_date',
        'due_date',
        'completed_at',
        'archived_at',
        'progress',
        'access_key',
    ];

    protected $casts = [
        'start_date'   => 'datetime',
        'due_date'     => 'datetime',
        'completed_at' => 'datetime',
        'archived_at'  => 'datetime',
        'progress'     => 'integer',
    ];

    // ──────────────────────────────────────────────
    //  RELATIONSHIPS
    // ──────────────────────────────────────────────

    /** Workspace yang menaungi project ini */
    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    /** Pemilik / pembuat project */
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Anggota tim project (many-to-many ke users via project_members).
     * Pivot menyimpan 'role' (owner|manager|member|viewer).
     */
    public function members()
    {
        return $this->belongsToMany(User::class, 'project_members', 'project_id', 'user_id')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    /**
     * Tasks yang terhubung ke project ini.
     * Menggunakan kolom project_id yang sudah ada di tabel tasks.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class, 'project_id');
    }

    /** Tasks yang belum selesai */
    public function openTasks()
    {
        return $this->hasMany(Task::class, 'project_id')
                    ->whereNull('completed_at');
    }

    /** Tasks yang sudah selesai */
    public function completedTasks()
    {
        return $this->hasMany(Task::class, 'project_id')
                    ->whereNotNull('completed_at');
    }

    // ──────────────────────────────────────────────
    //  ACCESSORS
    // ──────────────────────────────────────────────

    /**
     * Hitung progress % dari tasks yang selesai / total tasks.
     * Gunakan withCount() di controller agar tidak N+1.
     */
    public function getProgressAttribute(): int
    {
        // Jika progress sudah di-set di database, gunakan itu
        if (isset($this->attributes['progress']) && $this->attributes['progress'] !== null) {
            return (int) $this->attributes['progress'];
        }
        
        $total     = $this->tasks_count          ?? $this->tasks()->count();
        $completed = $this->completed_tasks_count ?? $this->completedTasks()->count();

        return $total > 0 ? (int) round(($completed / $total) * 100) : 0;
    }

    /** Jumlah tasks sebagai string "selesai/total" untuk card UI */
    public function getTasksSummaryAttribute(): string
    {
        $total     = $this->tasks_count          ?? $this->tasks()->count();
        $completed = $this->completed_tasks_count ?? $this->completedTasks()->count();

        return "{$completed}/{$total}";
    }

    /** Due date diformat untuk card UI (contoh: "Mar 15") */
    public function getFormattedDueDateAttribute(): string
    {
        return $this->due_date ? $this->due_date->format('M d') : '';
    }

    /** Get color class for UI */
    public function getColorClassAttribute(): string
    {
        $colors = [
            'blue' => 'ic-blue',
            'teal' => 'ic-teal',
            'yellow' => 'ic-yellow',
            'purple' => 'ic-purple',
            'pink' => 'ic-pink',
            'green' => 'ic-green',
        ];
        
        return $colors[$this->color ?? 'blue'] ?? 'ic-blue';
    }

    /** Get members data for card */
    public function getMembersDataAttribute()
    {
        if (!$this->relationLoaded('members')) {
            return [];
        }
        
        $palette = ['blue', 'purple', 'pink', 'green', 'amber', 'indigo'];
        
        return $this->members->map(function ($user, $i) use ($palette) {
            $parts = explode(' ', trim($user->name));
            return [
                'initials' => strtoupper(($parts[0][0] ?? '') . ($parts[1][0] ?? '')),
                'name' => $user->name,
                'color' => $palette[$i % count($palette)],
            ];
        })->values()->toArray();
    }

    // ──────────────────────────────────────────────
    //  SCOPES
    // ──────────────────────────────────────────────

    /** Scope: project milik user dalam workspace */
    public function scopeMine($query, $workspaceId = null, $userId = null)
    {
        return $query
            ->where('workspace_id', $workspaceId ?? session('workspace_id'))
            ->where('user_id',      $userId       ?? Auth::id());
    }

    /** Scope: project tim (user adalah member, bukan owner) dalam workspace */
    public function scopeTeamOf($query, $workspaceId = null, $userId = null)
    {
        $userId      = $userId      ?? Auth::id();
        $workspaceId = $workspaceId ?? session('workspace_id');

        return $query
            ->where('workspace_id', $workspaceId)
            ->where('user_id',      '!=', $userId)
            ->whereHas('members', fn($q) => $q->where('user_id', $userId));
    }

    /** Scope: semua project yang user ikuti (owner atau member) */
    public function scopeUserProjects($query, $userId = null, $workspaceId = null)
    {
        $userId = $userId ?? Auth::id();
        $workspaceId = $workspaceId ?? session('workspace_id');
        
        return $query
            ->where('workspace_id', $workspaceId)
            ->where(function($q) use ($userId) {
                $q->where('user_id', $userId)
                  ->orWhereHas('members', fn($m) => $m->where('user_id', $userId));
            });
    }

    /** Scope: hanya project aktif */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /** Scope: hanya project yang diarsipkan */
    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    /** Scope: filter by status */
    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /** Scope: filter by color */
    public function scopeByColor($query, string $color)
    {
        return $query->where('color', $color);
    }

    // ──────────────────────────────────────────────
    //  HELPERS
    // ──────────────────────────────────────────────

    /** Cek apakah user tertentu adalah member project ini */
    public function hasMember(int $userId): bool
    {
        return $this->user_id === $userId
            || $this->members()->where('user_id', $userId)->exists();
    }

    /** Cek apakah user adalah owner */
    public function isOwner(int $userId): bool
    {
        return $this->user_id === $userId;
    }

    /** Get user role in this project */
    public function getUserRole(int $userId): ?string
    {
        if ($this->user_id === $userId) {
            return 'owner';
        }
        
        $member = $this->members()->where('user_id', $userId)->first();
        return $member ? $member->pivot->role : null;
    }

    /** Archive project */
    public function archive(): void
    {
        $this->update(['status' => 'archived', 'archived_at' => now()]);
    }

    /** Restore project from archive */
    public function restore(): void
    {
        $this->update(['status' => 'active', 'archived_at' => null]);
    }

    /** Mark as completed */
    public function markAsCompleted(): void
    {
        $this->update(['status' => 'completed', 'completed_at' => now()]);
    }

    /** Check if project is overdue */
    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'completed';
    }

    /** Get overdue days */
    public function getOverdueDaysAttribute(): int
    {
        if (!$this->isOverdue()) return 0;
        return $this->due_date->diffInDays(now());
    }

    // ──────────────────────────────────────────────
    //  BOOT
    // ──────────────────────────────────────────────
    
    protected static function boot()
    {
        parent::boot();
        
        // Auto-set default values
        static::creating(function ($project) {
            if (empty($project->color)) {
                $project->color = 'blue';
            }
            if (empty($project->type)) {
                $project->type = 'personal';
            }
            if (empty($project->status)) {
                $project->status = 'active';
            }
        });
    }
}