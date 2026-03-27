<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SocialAccount;
use App\Models\Workspace;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect ke Google
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle callback dari Google
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Cek apakah user sudah login
            if (Auth::check()) {
                // User sudah login - connect akun Google
                return $this->connectAccount($googleUser);
            } else {
                // User belum login - login/register dengan Google
                return $this->loginOrRegisterWithGoogle($googleUser);
            }
            
        } catch (\Exception $e) {
            \Log::error('Google login error: ' . $e->getMessage());
            return redirect('/login')->with('error', 'Google login failed: ' . $e->getMessage());
        }
    }

    /**
     * Login atau register dengan Google
     * REDIRECT KE PROJECTS SETELAH LOGIN
     */
    private function loginOrRegisterWithGoogle($googleUser)
    {
        // Cek apakah social account sudah terdaftar
        $socialAccount = SocialAccount::where('provider', 'google')
            ->where('provider_id', $googleUser->getId())
            ->first();

        if ($socialAccount) {
            // Social account ditemukan, login user
            Auth::login($socialAccount->user);
            
            // ✅ REDIRECT KE PROJECTS
            return redirect()->intended('/projects');
        }

        // Cek apakah user dengan email ini sudah ada
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Buat user baru
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(24)),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
                'status' => 'active'
            ]);

            // Buat personal workspace untuk user baru
            $this->createPersonalWorkspace($user);
        }

        // Buat social account
        $user->socialAccounts()->create([
            'provider' => 'google',
            'provider_id' => $googleUser->getId(),
            'access_token' => $googleUser->token,
            'refresh_token' => $googleUser->refreshToken,
            'expires_at' => $googleUser->expiresIn ? now()->addSeconds($googleUser->expiresIn) : null,
            'metadata' => [
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'avatar' => $googleUser->getAvatar()
            ]
        ]);

        // Login user
        Auth::login($user);

        // ✅ REDIRECT KE PROJECTS
        return redirect()->intended('/projects');
    }

    /**
     * Connect akun Google ke user yang sudah login
     */
    private function connectAccount($googleUser)
    {
        $user = Auth::user();

        $existing = SocialAccount::where('provider', 'google')
            ->where('provider_id', $googleUser->getId())
            ->first();

        if ($existing && $existing->user_id !== $user->id) {
            return redirect('/profile')->with('error', 'Akun Google ini sudah terhubung ke user lain.');
        }

        if (!$existing) {
            $user->socialAccounts()->create([
                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
                'access_token' => $googleUser->token,
                'refresh_token' => $googleUser->refreshToken,
                'expires_at' => $googleUser->expiresIn ? now()->addSeconds($googleUser->expiresIn) : null,
                'metadata' => [
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'avatar' => $googleUser->getAvatar()
                ]
            ]);
        }

        return redirect('/profile')->with('success', 'Akun Google berhasil terhubung!');
    }

    /**
     * Buat personal workspace untuk user baru
     */
    private function createPersonalWorkspace(User $user): Workspace
    {
        $workspace = Workspace::create([
            'name' => $user->name . "'s Workspace",
            'slug' => Str::slug($user->name) . '-' . Str::random(6),
            'owner_id' => $user->id,
            'plan' => 'free',
            'settings' => [
                'personal' => true,
                'default_view' => 'board'
            ]
        ]);

        $role = Role::firstOrCreate(
            ['name' => 'Workspace Admin', 'scope' => 'workspace'],
            [
                'description' => 'Workspace administrator',
                'is_system' => true,
                'permissions' => ['*'],
                'hierarchy_level' => 90
            ]
        );

        $workspace->users()->attach($user->id, [
            'role_id' => $role->id,
            'status' => 'active',
            'joined_at' => now()
        ]);

        return $workspace;
    }
}