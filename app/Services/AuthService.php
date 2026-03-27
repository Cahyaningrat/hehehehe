<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use App\Models\Workspace;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\NewAccessToken;
use Laravel\Sanctum\PersonalAccessToken;
use Carbon\Carbon;

class AuthService
{
    /**
     * Register a new user
     */
    public function register(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'timezone' => $data['timezone'] ?? 'UTC',
            'status' => 'active'
        ]);

        // Create default personal workspace
        $this->createPersonalWorkspace($user);

        // Log activity
        ActivityLog::create([
            'user_id' => $user->id,
            'log_name' => 'auth',
            'description' => 'User registered',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => ['email' => $user->email]
        ]);

        return $user;
    }

    /**
     * Attempt to login
     */
    public function login(array $credentials): ?User
    {
        if (!Auth::attempt($credentials)) {
            return null;
        }

        $user = Auth::user();
        
        if ($user->status !== 'active') {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => ['Your account is not active.']
            ]);
        }

        // Log activity
        ActivityLog::create([
            'user_id' => $user->id,
            'log_name' => 'auth',
            'description' => 'User logged in',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => [
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]
        ]);

        return $user;
    }

    /**
     * Create API token for user with remember me support
     */
    public function createToken(User $user, ?string $deviceName = null, bool $remember = false, array $abilities = ['*']): NewAccessToken
    {
        $deviceName = $deviceName ?? request()->userAgent() ?? 'unknown-device';
        
        // Set expiry based on remember me
        $expiresAt = $remember ? now()->addDays(30) : now()->addDay();
        
        // Get IP address
        $ipAddress = request()->ip();
        
        // Create token with expiry
        $token = $user->createToken(
            $deviceName, 
            $abilities, 
            $expiresAt
        );
        
        // Update token with IP address
        if ($token->accessToken) {
            $token->accessToken->ip_address = $ipAddress;
            $token->accessToken->save();
        }
        
        return $token;
    }

    /**
     * Create refresh token for remember me
     */
    public function createRefreshToken(User $user): string
    {
        $refreshToken = $user->createToken(
            'refresh-token-' . Str::random(8),
            ['refresh'],
            now()->addDays(60) // Refresh token berlaku 60 hari
        );
        
        return $refreshToken->plainTextToken;
    }

    /**
     * Refresh access token using refresh token
     */
    public function refreshAccessToken(string $refreshToken, bool $remember = false): array
    {
        // Find the token in database
        $token = \Laravel\Sanctum\PersonalAccessToken::findToken($refreshToken);
        
        if (!$token || !$token->can('refresh')) {
            throw ValidationException::withMessages([
                'refresh_token' => ['Invalid or expired refresh token.']
            ]);
        }
        
        // Check if token is expired
        if ($token->expires_at && Carbon::now()->greaterThan($token->expires_at)) {
            $token->delete();
            throw ValidationException::withMessages([
                'refresh_token' => ['Refresh token has expired.']
            ]);
        }
        
        $user = $token->tokenable;
        
        // Revoke old refresh token
        $token->delete();
        
        // Create new tokens
        $newToken = $this->createToken($user, null, $remember);
        $newRefreshToken = $remember ? $this->createRefreshToken($user) : null;
        
        return [
            'token' => $newToken,
            'refresh_token' => $newRefreshToken,
            'expires_in' => $remember ? 2592000 : 86400 // 30 days or 24 hours
        ];
    }

    /**
     * Logout user with options
     */
    public function logout(User $user, ?string $sessionId = null, bool $logoutAll = false): void
    {
        if ($logoutAll) {
            // Logout from all devices
            $count = $user->tokens()->count();
            $user->tokens()->delete();
            
            ActivityLog::create([
                'user_id' => $user->id,
                'log_name' => 'auth',
                'description' => 'Logged out from all devices',
                'subject_type' => User::class,
                'subject_id' => $user->id,
                'properties' => [
                    'sessions_count' => $count
                ]
            ]);
        } elseif ($sessionId) {
            // Logout from specific device
            $deleted = $user->tokens()->where('id', $sessionId)->delete();
            
            if ($deleted) {
                ActivityLog::create([
                    'user_id' => $user->id,
                    'log_name' => 'auth',
                    'description' => 'Logged out from device',
                    'subject_type' => User::class,
                    'subject_id' => $user->id,
                    'properties' => [
                        'session_id' => $sessionId
                    ]
                ]);
            }
        } else {
            // Logout from current device
            $currentToken = $user->currentAccessToken();
            if ($currentToken) {
                $deviceName = $currentToken->name;
                $currentToken->delete();
                
                ActivityLog::create([
                    'user_id' => $user->id,
                    'log_name' => 'auth',
                    'description' => 'Logged out from current device',
                    'subject_type' => User::class,
                    'subject_id' => $user->id,
                    'properties' => [
                        'device' => $deviceName
                    ]
                ]);
            }
        }
    }

    /**
     * Revoke a specific session
     */
    public function revokeSession(User $user, string $sessionId): void
    {
        // Cari token menggunakan query builder - pastikan mendapatkan model Eloquent
        $token = $user->tokens()->where('id', $sessionId)->first();
        
        if (!$token) {
            throw ValidationException::withMessages([
                'session_id' => ['Session not found.']
            ]);
        }
        
        // Pastikan currentAccessToken ada
        $currentToken = $user->currentAccessToken();
        
        // Don't allow revoking current session
        if ($currentToken && $token->id === $currentToken->id) {
            throw ValidationException::withMessages([
                'session_id' => ['Cannot revoke current session. Use logout instead.']
            ]);
        }
        
        // Simpan informasi token sebelum dihapus untuk activity log
        $tokenName = $token->name;
        $tokenId = $token->id;
        
        // Hapus token - pastikan token adalah model Eloquent
        if ($token instanceof \Laravel\Sanctum\PersonalAccessToken) {
            $token->delete();
        } else {
            // Fallback: hapus melalui query builder
            $user->tokens()->where('id', $sessionId)->delete();
        }
        
        // Catat activity log
        ActivityLog::create([
            'user_id' => $user->id,
            'log_name' => 'auth',
            'description' => 'Revoked session',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => [
                'device' => $tokenName,
                'session_id' => $tokenId,
                'revoked_at' => now()->toDateTimeString()
            ]
        ]);
    }

    /**
     * Logout from all other sessions except current
     */
    public function logoutOtherSessions(User $user): int
    {
        $currentTokenId = $user->currentAccessToken()->id;
        
        $count = $user->tokens()
            ->where('id', '!=', $currentTokenId)
            ->count();
        
        $user->tokens()
            ->where('id', '!=', $currentTokenId)
            ->delete();
        
        ActivityLog::create([
            'user_id' => $user->id,
            'log_name' => 'auth',
            'description' => 'Logged out from other devices',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => [
                'sessions_count' => $count
            ]
        ]);
        
        return $count;
    }

    /**
     * Get active sessions with enhanced information
     */
    public function getActiveSessions(User $user): array
    {
        return $user->tokens()
            ->orderBy('last_used_at', 'desc')
            ->get()
            ->map(function ($token) {
                $isCurrent = $token->id === request()->user()?->currentAccessToken()?->id;
                
                return [
                    'id' => $token->id,
                    'device' => $token->name,
                    'ip' => $token->ip_address,
                    'last_used' => $token->last_used_at?->diffForHumans(),
                    'last_used_raw' => $token->last_used_at,
                    'created_at' => $token->created_at?->diffForHumans(),
                    'created_at_raw' => $token->created_at,
                    'expires_at' => $token->expires_at?->diffForHumans(),
                    'expires_at_raw' => $token->expires_at,
                    'is_remember' => $token->expires_at ? 
                        $token->expires_at->diffInDays(now()) > 1 : false,
                    'is_current' => $isCurrent,
                    'is_expired' => $token->expires_at ? 
                        Carbon::now()->greaterThan($token->expires_at) : false
                ];
            })
            ->toArray();
    }

    /**
     * Clean expired tokens
     */
    public function cleanExpiredTokens(): int
    {
        return PersonalAccessToken::where('expires_at', '<', now())
            ->delete();
    }

    /**
     * Send password reset link
     */
    public function sendPasswordResetLink(string $email): string
    {
        $status = Password::sendResetLink(['email' => $email]);

        if ($status !== Password::RESET_LINK_SENT) {
            throw ValidationException::withMessages([
                'email' => [__($status)]
            ]);
        }

        return __($status);
    }

    /**
     * Reset password
     */
    public function resetPassword(array $data): User
    {
        $status = Password::reset(
            $data,
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();

                // Revoke all tokens (force logout from all devices)
                $user->tokens()->delete();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)]
            ]);
        }

        $user = User::where('email', $data['email'])->first();

        ActivityLog::create([
            'user_id' => $user->id,
            'log_name' => 'auth',
            'description' => 'Password reset',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => [
                'method' => 'reset'
            ]
        ]);

        return $user;
    }

    /**
     * Verify email
     */
    public function verifyEmail(User $user): void
    {
        $user->markEmailAsVerified();

        ActivityLog::create([
            'user_id' => $user->id,
            'log_name' => 'auth',
            'description' => 'Email verified',
            'subject_type' => User::class,
            'subject_id' => $user->id
        ]);
    }

    /**
     * Resend verification email
     */
    public function resendVerificationEmail(User $user): void
    {
        $user->sendEmailVerificationNotification();
    }

    /**
     * Change password
     */
    public function changePassword(User $user, string $currentPassword, string $newPassword, bool $logoutOthers = false): bool
    {
        if (!Hash::check($currentPassword, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.']
            ]);
        }

        $user->password = Hash::make($newPassword);
        $user->save();

        // Revoke all tokens except current if requested
        if ($logoutOthers) {
            $this->logoutOtherSessions($user);
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'log_name' => 'auth',
            'description' => 'Password changed',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => [
                'logout_others' => $logoutOthers
            ]
        ]);

        return true;
    }

    /**
     * Create personal workspace for new user
     */
    protected function createPersonalWorkspace(User $user): Workspace
    {
        $workspace = Workspace::create([
            'name' => "{$user->name}'s Workspace",
            'slug' => Str::slug("{$user->name}-workspace") . '-' . Str::random(6),
            'owner_id' => $user->id,
            'plan' => 'free',
            'settings' => [
                'personal' => true,
                'default_view' => 'board'
            ]
        ]);

        // Assign owner role
        $ownerRole = Role::where('name', 'Workspace Admin')->first();
        $workspace->users()->attach($user->id, [
            'role_id' => $ownerRole->id,
            'status' => 'active',
            'joined_at' => now()
        ]);

        // Create default statuses and priorities
        $this->createDefaultTaskConfigs($workspace);

        return $workspace;
    }

    /**
     * Create default task configurations for workspace
     */
    protected function createDefaultTaskConfigs(Workspace $workspace): void
    {
        // Default statuses
        $statuses = [
            ['name' => 'Backlog', 'color' => '#9CA3AF', 'order' => 0, 'is_default' => true, 'type' => 'todo'],
            ['name' => 'To Do', 'color' => '#3B82F6', 'order' => 1, 'type' => 'todo'],
            ['name' => 'In Progress', 'color' => '#F59E0B', 'order' => 2, 'type' => 'in_progress'],
            ['name' => 'Review', 'color' => '#8B5CF6', 'order' => 3, 'type' => 'review'],
            ['name' => 'Done', 'color' => '#10B981', 'order' => 4, 'is_completed' => true, 'type' => 'completed']
        ];

        foreach ($statuses as $status) {
            $workspace->taskStatuses()->create($status);
        }

        // Default priorities
        $priorities = [
            ['name' => 'Low', 'color' => '#10B981', 'level' => 10, 'order' => 0, 'is_default' => true],
            ['name' => 'Medium', 'color' => '#F59E0B', 'level' => 50, 'order' => 1],
            ['name' => 'High', 'color' => '#EF4444', 'level' => 80, 'order' => 2],
            ['name' => 'Urgent', 'color' => '#DC2626', 'level' => 100, 'order' => 3]
        ];

        foreach ($priorities as $priority) {
            $workspace->taskPriorities()->create($priority);
        }
    }
}