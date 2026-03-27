<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'task_id',
        'user_id',
        'parent_id',
        'content',
        'mentions',
        'attachments',
        'is_edited',
        'edited_at',
        'is_pinned',
        'pinned_at'
    ];

    protected $casts = [
        'mentions' => 'array',
        'attachments' => 'array',
        'is_edited' => 'boolean',
        'is_pinned' => 'boolean',
        'edited_at' => 'datetime',
        'pinned_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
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

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'comment_id');
    }

    // Scopes
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }

    public function scopeForTask($query, $taskId)
    {
        return $query->where('task_id', $taskId);
    }

    // Accessors
    public function getMentionedUsersAttribute()
    {
        if (!$this->mentions) {
            return collect();
        }

        return User::whereIn('id', $this->mentions)->get();
    }

    public function getHasRepliesAttribute()
    {
        return $this->replies()->count() > 0;
    }

    // Methods
    public function edit($content)
    {
        $this->content = $content;
        $this->is_edited = true;
        $this->edited_at = now();
        $this->save();
    }

    public function pin()
    {
        $this->is_pinned = true;
        $this->pinned_at = now();
        $this->save();
    }

    public function unpin()
    {
        $this->is_pinned = false;
        $this->pinned_at = null;
        $this->save();
    }

    public function addReply($content, User $user)
    {
        return $this->replies()->create([
            'task_id' => $this->task_id,
            'user_id' => $user->id,
            'content' => $content
        ]);
    }
}