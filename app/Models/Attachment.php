<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attachment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'task_id',
        'comment_id',
        'user_id',
        'filename',
        'original_filename',
        'mime_type',
        'size',
        'path',
        'disk',
        'thumbnail_path',
        'metadata',
        'download_count'
    ];

    protected $casts = [
        'metadata' => 'array',
        'size' => 'integer',
        'download_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function uploader()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scopes
    public function scopeForTask($query, $taskId)
    {
        return $query->where('task_id', $taskId);
    }

    public function scopeForComment($query, $commentId)
    {
        return $query->where('comment_id', $commentId);
    }

    public function scopeByType($query, $mimeType)
    {
        return $query->where('mime_type', 'like', $mimeType . '%');
    }

    // Accessors
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->path);
    }

    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail_path 
            ? asset('storage/' . $this->thumbnail_path) 
            : null;
    }

    public function getFileSizeAttribute()
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->size;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 2) . ' ' . $units[$unit];
    }
    
    // Alias for file_size (for consistency with view)
    public function getSizeFormattedAttribute()
    {
        return $this->file_size;
    }
    
    // Get extension from original filename
    public function getExtensionAttribute()
    {
        return pathinfo($this->original_filename, PATHINFO_EXTENSION);
    }
    
    // Get icon class based on file type
    public function getIconClassAttribute()
    {
        $ext = strtolower($this->extension);
        
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
            return 'file-image';
        } elseif (in_array($ext, ['pdf'])) {
            return 'file-pdf';
        } elseif (in_array($ext, ['doc', 'docx'])) {
            return 'file-doc';
        } elseif (in_array($ext, ['xls', 'xlsx'])) {
            return 'file-xls';
        } elseif (in_array($ext, ['zip', 'rar', '7z'])) {
            return 'file-zip';
        } elseif (in_array($ext, ['txt'])) {
            return 'file-txt';
        }
        
        return 'file-other';
    }

    public function getIsImageAttribute()
    {
        return strpos($this->mime_type, 'image/') === 0;
    }

    public function getIsPdfAttribute()
    {
        return $this->mime_type === 'application/pdf';
    }
    
    public function getIsDocAttribute()
    {
        return in_array($this->mime_type, [
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ]);
    }
    
    public function getIsSpreadsheetAttribute()
    {
        return in_array($this->mime_type, [
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ]);
    }
    
    public function getIsArchiveAttribute()
    {
        return in_array($this->mime_type, [
            'application/zip',
            'application/x-rar-compressed',
            'application/x-7z-compressed'
        ]);
    }
    
    public function getIsTextAttribute()
    {
        return $this->mime_type === 'text/plain';
    }
    
    // Get original name (alias for original_filename)
    public function getOriginalNameAttribute()
    {
        return $this->original_filename;
    }

    // Methods
    public function incrementDownloadCount()
    {
        $this->increment('download_count');
    }
    
    // Get download URL with count increment
    public function getDownloadUrlAttribute()
    {
        return route('tasks.attachments.download', $this->id);
    }
    
    // Check if file exists in storage
    public function fileExists()
    {
        return \Storage::disk($this->disk)->exists($this->path);
    }
    
    // Delete file from storage
    public function deleteFile()
    {
        if ($this->fileExists()) {
            \Storage::disk($this->disk)->delete($this->path);
        }
        
        if ($this->thumbnail_path && \Storage::disk($this->disk)->exists($this->thumbnail_path)) {
            \Storage::disk($this->disk)->delete($this->thumbnail_path);
        }
    }
    
    // Override delete method to also delete file
    protected static function booted()
    {
        static::deleting(function ($attachment) {
            $attachment->deleteFile();
        });
    }
}