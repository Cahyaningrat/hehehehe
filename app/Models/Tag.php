<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'workspace_id',
        'name',
        'color',
        'icon',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Workspace relation
    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    // Task relations - ASK TAG PIVOT
    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'task_tag')
                    ->using(TaskTag::class)  // Menggunakan pivot model
                    ->withTimestamps();
    }

    public function taskPivots()
    {
        return $this->hasMany(TaskTag::class);
    }

    // Status scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    // Search scopes
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%");
    }

    // Popularity scopes - TASK TAG
    public function scopePopular($query, $limit = 10)
    {
        return $query->withCount('tasks')
                     ->orderBy('tasks_count', 'desc')
                     ->limit($limit);
    }

    public function scopeMostUsed($query, $limit = 10)
    {
        return $query->withCount('tasks')
                     ->having('tasks_count', '>', 0)
                     ->orderBy('tasks_count', 'desc')
                     ->limit($limit);
    }

    public function scopeLeastUsed($query, $limit = 10)
    {
        return $query->withCount('tasks')
                     ->orderBy('tasks_count', 'asc')
                     ->limit($limit);
    }

    // Usage scopes - TASK TAG
    public function scopeUsed($query)
    {
        return $query->has('tasks', '>', 0);
    }

    public function scopeUnused($query)
    {
        return $query->has('tasks', '=', 0);
    }

    // Color scopes
    public function scopeByColor($query, $color)
    {
        return $query->where('color', $color);
    }

    public function scopeWithColor($query)
    {
        return $query->whereNotNull('color');
    }

    // Workspace scope
    public function scopeInWorkspace($query, $workspaceId)
    {
        return $query->where('workspace_id', $workspaceId);
    }

    public function getFormattedColorAttribute()
    {
        return $this->color ?? '#6B7280';
    }

    // TASK RELATED ACCESSORS - BERDASARKAN TASK TAG
    public function getTasksCountAttribute()
    {
        return $this->tasks()->count();
    }

    public function getActiveTasksCountAttribute()
    {
        return $this->tasks()
                    ->whereHas('status', function($q) {
                        $q->where('is_completed', false);
                    })
                    ->count();
    }

    public function getCompletedTasksCountAttribute()
    {
        return $this->tasks()
                    ->whereHas('status', function($q) {
                        $q->where('is_completed', true);
                    })
                    ->count();
    }

    public function getTaskIdsAttribute()
    {
        return $this->tasks->pluck('id')->toArray();
    }

    public function getHasTasksAttribute()
    {
        return $this->tasks()->count() > 0;
    }

    public function getUsagePercentageAttribute()
    {
        $totalTasks = Task::where('workspace_id', $this->workspace_id)->count();
        if ($totalTasks === 0) {
            return 0;
        }
        return round(($this->tasks_count / $totalTasks) * 100, 2);
    }

    public function getRecentTasksAttribute($limit = 5)
    {
        return $this->tasks()
                    ->latest()
                    ->limit($limit)
                    ->get();
    }

    // Status methods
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

    public function attachToTask($taskId)
    {
        if (!$this->tasks()->where('task_id', $taskId)->exists()) {
            return TaskTag::create([
                'task_id' => $taskId,
                'tag_id' => $this->id
            ]);
        }
        return false;
    }

    public function attachToTasks(array $taskIds)
    {
        $attached = [];
        foreach ($taskIds as $taskId) {
            if ($result = $this->attachToTask($taskId)) {
                $attached[] = $result;
            }
        }
        return $attached;
    }

    public function detachFromTask($taskId)
    {
        return TaskTag::where('tag_id', $this->id)
                      ->where('task_id', $taskId)
                      ->delete();
    }

    public function detachFromTasks(array $taskIds)
    {
        return TaskTag::where('tag_id', $this->id)
                      ->whereIn('task_id', $taskIds)
                      ->delete();
    }


    public function detachFromAllTasks()
    {
        return TaskTag::where('tag_id', $this->id)->delete();
    }

    public function isAttachedToTask($taskId)
    {
        return $this->tasks()->where('task_id', $taskId)->exists();
    }

    public function getOverdueTasks()
    {
        return $this->tasks()
                    ->where('due_date', '<', now())
                    ->whereNull('completed_at')
                    ->get();
    }

    public function getDueTodayTasks()
    {
        return $this->tasks()
                    ->whereDate('due_date', today())
                    ->whereNull('completed_at')
                    ->get();
    }

    public function getStatistics()
    {
        return [
            'total_tasks' => $this->tasks_count,
            'active_tasks' => $this->active_tasks_count,
            'completed_tasks' => $this->completed_tasks_count,
            'usage_percentage' => $this->usage_percentage,
            'by_priority' => $this->getTasksGroupedByPriority(),
            'by_status' => $this->getTasksGroupedByStatus(),
            'by_assignee' => $this->getTasksGroupedByAssignee()
        ];
    }

    protected function getTasksGroupedByPriority()
    {
        return $this->tasks()
                    ->with('priority')
                    ->get()
                    ->groupBy(function($task) {
                        return $task->priority ? $task->priority->name : 'No Priority';
                    })
                    ->map(function($group) {
                        return $group->count();
                    });
    }

    protected function getTasksGroupedByStatus()
    {
        return $this->tasks()
                    ->with('status')
                    ->get()
                    ->groupBy(function($task) {
                        return $task->status ? $task->status->name : 'No Status';
                    })
                    ->map(function($group) {
                        return $group->count();
                    });
    }

    protected function getTasksGroupedByAssignee()
    {
        $result = [];
        $tasks = $this->tasks()->with('assignees')->get();
        
        foreach ($tasks as $task) {
            foreach ($task->assignees as $assignee) {
                $name = $assignee->name;
                if (!isset($result[$name])) {
                    $result[$name] = 0;
                }
                $result[$name]++;
            }
        }
        
        return $result;
    }

    public static function getPopularTags($workspaceId, $limit = 10)
    {
        return self::where('workspace_id', $workspaceId)
                    ->withCount('tasks')
                    ->having('tasks_count', '>', 0)
                    ->orderBy('tasks_count', 'desc')
                    ->limit($limit)
                    ->get()
                    ->map(function($tag) {
                        return [
                            'id' => $tag->id,
                            'name' => $tag->name,
                            'color' => $tag->color,
                            'tasks_count' => $tag->tasks_count,
                            'active_tasks' => $tag->active_tasks_count
                        ];
                    });
    }

    /**
     * Get tag cloud data
     */
    public static function getTagCloud($workspaceId, $minSize = 1, $maxSize = 5)
    {
        $tags = self::where('workspace_id', $workspaceId)
                    ->withCount('tasks')
                    ->get();
        
        if ($tags->isEmpty()) {
            return collect();
        }

        $maxCount = $tags->max('tasks_count');
        $minCount = $tags->min('tasks_count');
        $range = $maxCount - $minCount;

        return $tags->map(function($tag) use ($minCount, $maxCount, $minSize, $maxSize, $range) {
            $size = $minSize;
            if ($range > 0) {
                $size = $minSize + (($tag->tasks_count - $minCount) / $range) * ($maxSize - $minSize);
            }
            
            return [
                'id' => $tag->id,
                'name' => $tag->name,
                'color' => $tag->color,
                'size' => round($size, 2),
                'count' => $tag->tasks_count
            ];
        })->sortByDesc('count');
    }

    /**
     * Bulk create tags
     */
    public static function bulkCreate($workspaceId, array $tagNames)
    {
        $created = [];
        foreach ($tagNames as $name) {
            $tag = self::firstOrCreate([
                'workspace_id' => $workspaceId,
                'name' => trim($name)
            ]);
            $created[] = $tag;
        }
        return $created;
    }
}