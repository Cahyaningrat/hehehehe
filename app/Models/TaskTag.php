<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TaskTag extends Pivot
{
    use HasFactory;

    protected $table = 'task_tag';

    protected $fillable = [
        'task_id',
        'tag_id'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }

    // Scopes
    public function scopeForTask($query, $taskId)
    {
        return $query->where('task_id', $taskId);
    }

    public function scopeForTag($query, $tagId)
    {
        return $query->where('tag_id', $tagId);
    }

    public function scopeInWorkspace($query, $workspaceId)
    {
        return $query->whereHas('task', function($q) use ($workspaceId) {
            $q->where('workspace_id', $workspaceId);
        })->orWhereHas('tag', function($q) use ($workspaceId) {
            $q->where('workspace_id', $workspaceId);
        });
    }

    // Accessors
    public function getTaskNameAttribute()
    {
        return $this->task ? $this->task->title : null;
    }

    public function getTagNameAttribute()
    {
        return $this->tag ? $this->tag->name : null;
    }

    public function getTagColorAttribute()
    {
        return $this->tag ? $this->tag->color : null;
    }

    // Methods
    public static function addTagToTask($taskId, $tagId)
    {
        return self::firstOrCreate([
            'task_id' => $taskId,
            'tag_id' => $tagId
        ]);
    }

    public static function removeTagFromTask($taskId, $tagId)
    {
        return self::where('task_id', $taskId)
                   ->where('tag_id', $tagId)
                   ->delete();
    }

    public static function syncTagsForTask($taskId, array $tagIds)
    {
        // Delete existing tags not in the new list
        self::where('task_id', $taskId)
            ->whereNotIn('tag_id', $tagIds)
            ->delete();

        // Add new tags
        foreach ($tagIds as $tagId) {
            self::firstOrCreate([
                'task_id' => $taskId,
                'tag_id' => $tagId
            ]);
        }
    }

    public static function getPopularTags($workspaceId, $limit = 10)
    {
        return self::select('tag_id', \DB::raw('count(*) as total'))
            ->whereHas('tag', function($q) use ($workspaceId) {
                $q->where('workspace_id', $workspaceId);
            })
            ->groupBy('tag_id')
            ->orderBy('total', 'desc')
            ->with('tag')
            ->limit($limit)
            ->get();
    }
}