<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sessions';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'user_id',
        'ip_address',
        'user_agent',
        'payload',
        'last_activity'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'payload' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query, $minutes = 5)
    {
        return $query->where('last_activity', '>', time() - ($minutes * 60));
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeFromIp($query, $ipAddress)
    {
        return $query->where('ip_address', $ipAddress);
    }

    public function scopeWithUserAgent($query, $userAgent)
    {
        return $query->where('user_agent', 'like', "%{$userAgent}%");
    }

    public function scopeOlderThan($query, $minutes)
    {
        return $query->where('last_activity', '<', time() - ($minutes * 60));
    }

    public function getLastActivityAttribute($value)
    {
        return $value ? \Carbon\Carbon::createFromTimestamp($value) : null;
    }

    public function getLastActiveAttribute()
    {
        return $this->last_activity ? $this->last_activity->diffForHumans() : null;
    }

    public function getDeviceAttribute()
    {
        $userAgent = $this->user_agent;
        
        if (preg_match('/mobile/i', $userAgent)) {
            return 'Mobile';
        } elseif (preg_match('/tablet/i', $userAgent)) {
            return 'Tablet';
        } elseif (preg_match('/bot|crawl|slurp|spider/i', $userAgent)) {
            return 'Bot';
        }
        
        return 'Desktop';
    }

    public function getPlatformAttribute()
    {
        $userAgent = $this->user_agent;
        
        if (preg_match('/windows nt/i', $userAgent)) {
            return 'Windows';
        } elseif (preg_match('/macintosh|mac os x/i', $userAgent)) {
            return 'macOS';
        } elseif (preg_match('/linux/i', $userAgent)) {
            return 'Linux';
        } elseif (preg_match('/android/i', $userAgent)) {
            return 'Android';
        } elseif (preg_match('/iphone|ipad|ipod/i', $userAgent)) {
            return 'iOS';
        }
        
        return 'Unknown';
    }

    public function getBrowserAttribute()
    {
        $userAgent = $this->user_agent;
        
        if (preg_match('/firefox/i', $userAgent)) {
            return 'Firefox';
        } elseif (preg_match('/chrome/i', $userAgent)) {
            return 'Chrome';
        } elseif (preg_match('/safari/i', $userAgent)) {
            return 'Safari';
        } elseif (preg_match('/edge/i', $userAgent)) {
            return 'Edge';
        } elseif (preg_match('/opera|opr/i', $userAgent)) {
            return 'Opera';
        } elseif (preg_match('/msie|trident/i', $userAgent)) {
            return 'Internet Explorer';
        }
        
        return 'Unknown';
    }

    public function getLocationAttribute()
    {
        // This would typically call an IP geolocation service
        // For now, return null or a default value
        return null;
    }

    public function getStatusAttribute()
    {
        $lastActivity = $this->last_activity;
        
        if (!$lastActivity) {
            return 'unknown';
        }
        
        $minutesSinceLastActivity = $lastActivity->diffInMinutes(now());
        
        if ($minutesSinceLastActivity <= 5) {
            return 'active';
        } elseif ($minutesSinceLastActivity <= 30) {
            return 'idle';
        } else {
            return 'inactive';
        }
    }

    public function getFormattedPayloadAttribute()
    {
        return $this->payload ?? [];
    }


    public function getIsCurrentAttribute()
    {
        return $this->id === session()->getId();
    }

    public function isActive($minutes = 5): bool
    {
        return $this->last_activity && 
               $this->last_activity->diffInMinutes(now()) <= $minutes;
    }

    public function belongsToUser(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    public function touchActivity(): bool
    {
        $this->last_activity = time();
        return $this->save();
    }

    public function invalidate(): bool
    {
        return $this->delete();
    }

    public function getData(string $key = null, $default = null)
    {
        $payload = $this->formatted_payload;
        
        if (is_null($key)) {
            return $payload;
        }
        
        return data_get($payload, $key, $default);
    }

    public static function cleanUp(int $minutes = 120): int
    {
        return self::olderThan($minutes)->delete();
    }

    public static function getActiveCount(int $minutes = 5): int
    {
        return self::active($minutes)->count();
    }

    public static function getStatsByDevice(int $minutes = null): array
    {
        $query = self::query();
        
        if ($minutes) {
            $query->active($minutes);
        }
        
        return $query->get()
            ->groupBy('device')
            ->map(function($sessions) {
                return $sessions->count();
            })
            ->toArray();
    }

    public static function getStatsByBrowser(int $minutes = null): array
    {
        $query = self::query();
        
        if ($minutes) {
            $query->active($minutes);
        }
        
        return $query->get()
            ->groupBy('browser')
            ->map(function($sessions) {
                return $sessions->count();
            })
            ->toArray();
    }

    public static function getStatsByPlatform(int $minutes = null): array
    {
        $query = self::query();
        
        if ($minutes) {
            $query->active($minutes);
        }
        
        return $query->get()
            ->groupBy('platform')
            ->map(function($sessions) {
                return $sessions->count();
            })
            ->toArray();
    }

    public static function getRecentWithUser(int $limit = 50)
    {
        return self::with('user')
            ->orderBy('last_activity', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($session) {
                return [
                    'id' => $session->id,
                    'user' => $session->user ? $session->user->name : 'Guest',
                    'email' => $session->user ? $session->user->email : null,
                    'ip' => $session->ip_address,
                    'device' => $session->device,
                    'browser' => $session->browser,
                    'platform' => $session->platform,
                    'last_active' => $session->last_active,
                    'status' => $session->status,
                    'is_current' => $session->is_current
                ];
            });
    }

    public static function getUserSessions(int $userId)
    {
        return self::forUser($userId)
            ->orderBy('last_activity', 'desc')
            ->get()
            ->map(function($session) use ($userId) {
                return [
                    'id' => $session->id,
                    'ip' => $session->ip_address,
                    'device' => $session->device,
                    'browser' => $session->browser,
                    'platform' => $session->platform,
                    'last_active' => $session->last_active,
                    'status' => $session->status,
                    'is_current' => $session->is_current
                ];
            });
    }
}