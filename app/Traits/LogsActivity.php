<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            $model->writeActivity('created');
        });

        static::updated(function ($model) {
            $model->writeActivity('updated');
        });

        static::deleted(function ($model) {
            $model->writeActivity('deleted');
        });
    }

    public function writeActivity(string $event): void
    {
        // Skip logging jika tidak perlu
        if (method_exists($this, 'shouldLogActivity') && !$this->shouldLogActivity()) {
            return;
        }

        $properties = [];

        if ($event === 'updated') {
            $properties = [
                'old' => $this->getOriginal(),
                'attributes' => $this->getChanges(),
            ];
        }

        ActivityLog::create([
            'workspace_id' => $this->workspace_id ?? null,
            'user_id'      => Auth::id(),
            'log_name'     => class_basename($this),
            'description'  => $this->getActivityDescription($event),
            'subject_type' => get_class($this),
            'subject_id'   => $this->id,
            'causer_type'  => Auth::check() ? get_class(Auth::user()) : null,
            'causer_id'    => Auth::id(),
            'properties'   => $properties ?: null,
            'batch_uuid'   => (string) Str::uuid(),
            'event'        => $event,
        ]);
    }

    protected function getActivityDescription(string $event): string
    {
        return ucfirst($event) . ' ' . class_basename($this);
    }

    public function activities()
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }
}
