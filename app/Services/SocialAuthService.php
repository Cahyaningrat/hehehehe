<?php

namespace App\Services;

use App\Models\User;
use App\Models\SocialAccount;
use App\Models\ActivityLog;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Two\AbstractProvider;

class SocialAuthService
{
    /**
     * Handle social login callback
     */
    public function handleCallback(string $provider, string $code): ?User
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
            
            // Find or create social account
            $socialAccount = SocialAccount::where('provider', $provider)
                ->where('provider_id', $socialUser->getId())
                ->first();

            if ($socialAccount) {
                $user = $socialAccount->user;
                $this->updateSocialAccount($socialAccount, $socialUser);
            } else {
                // Find user by email
                $user = User::where('email', $socialUser->getEmail())->first();

                if (!$user) {
                    // Create new user
                    $user = $this->createUserFromSocial($socialUser);
                }

                // Create social account
                $this->createSocialAccount($user, $provider, $socialUser);
            }

            // Log activity
            ActivityLog::create([
                'user_id' => $user->id,
                'log_name' => 'auth',
                'description' => "Logged in via {$provider}",
                'subject_type' => SocialAccount::class,
                'subject_id' => $user->socialAccounts()->where('provider', $provider)->first()->id
            ]);

            return $user;

        } catch (\Exception $e) {
            \Log::error('Social login error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create user from social data
     */
    protected function createUserFromSocial($socialUser): User
    {
        return User::create([
            'name' => $socialUser->getName() ?? $socialUser->getNickname(),
            'email' => $socialUser->getEmail(),
            'password' => Hash::make(Str::random(24)),
            'avatar' => $socialUser->getAvatar(),
            'email_verified_at' => now(),
            'status' => 'active'
        ]);
    }

    /**
     * Create social account
     */
    protected function createSocialAccount(User $user, string $provider, $socialUser): SocialAccount
    {
        return $user->socialAccounts()->create([
            'provider' => $provider,
            'provider_id' => $socialUser->getId(),
            'access_token' => $socialUser->token,
            'refresh_token' => $socialUser->refreshToken,
            'expires_at' => $socialUser->expiresIn ? now()->addSeconds($socialUser->expiresIn) : null,
            'metadata' => [
                'nickname' => $socialUser->getNickname(),
                'name' => $socialUser->getName(),
                'email' => $socialUser->getEmail(),
                'avatar' => $socialUser->getAvatar()
            ]
        ]);
    }

    /**
     * Update social account
     */
    protected function updateSocialAccount(SocialAccount $account, $socialUser): void
    {
        $account->update([
            'access_token' => $socialUser->token,
            'refresh_token' => $socialUser->refreshToken ?? $account->refresh_token,
            'expires_at' => $socialUser->expiresIn ? now()->addSeconds($socialUser->expiresIn) : null,
            'metadata' => array_merge($account->metadata ?? [], [
                'last_sync' => now(),
                'avatar' => $socialUser->getAvatar()
            ])
        ]);
    }

    /**
     * Get social login URL
     */
    public function getRedirectUrl(string $provider): string
    {
        return Socialite::driver($provider)
            ->redirect()
            ->getTargetUrl();
    }

    /**
     * Connect social account to existing user
     */
    public function connectAccount(User $user, string $provider, string $code): SocialAccount
    {
        $socialUser = Socialite::driver($provider)->user();

        // Check if account already connected to another user
        $existing = SocialAccount::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if ($existing && $existing->user_id !== $user->id) {
            throw new \Exception('This social account is already connected to another user.');
        }

        if ($existing) {
            return $existing;
        }

        $account = $this->createSocialAccount($user, $provider, $socialUser);

        ActivityLog::create([
            'user_id' => $user->id,
            'log_name' => 'auth',
            'description' => "Connected {$provider} account",
            'subject_type' => SocialAccount::class,
            'subject_id' => $account->id
        ]);

        return $account;
    }

    /**
     * Disconnect social account
     */
    public function disconnectAccount(User $user, string $provider): bool
    {
        $account = $user->socialAccounts()->where('provider', $provider)->first();

        if (!$account) {
            throw new \Exception('Social account not found.');
        }

        // Check if user has password set
        if (!$user->password && $user->socialAccounts()->count() <= 1) {
            throw new \Exception('Cannot disconnect last authentication method. Please set a password first.');
        }

        $account->delete();

        ActivityLog::create([
            'user_id' => $user->id,
            'log_name' => 'auth',
            'description' => "Disconnected {$provider} account",
            'subject_type' => User::class,
            'subject_id' => $user->id
        ]);

        return true;
    }

    /**
     * Get connected accounts
     */
    public function getConnectedAccounts(User $user): array
    {
        return $user->socialAccounts()
            ->get()
            ->map(function ($account) {
                return [
                    'provider' => $account->provider,
                    'connected_at' => $account->created_at->diffForHumans(),
                    'last_sync' => $account->metadata['last_sync'] ?? null,
                    'avatar' => $account->metadata['avatar'] ?? null
                ];
            })
            ->toArray();
    }
}