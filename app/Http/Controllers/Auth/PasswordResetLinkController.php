<?php
// app/Http/Controllers/Auth/PasswordResetLinkController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class PasswordResetLinkController extends Controller
{
    /**
     * Send a password reset link to the given user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Rate limiting: 3 attempts per hour per email
        $key = 'reset-password:' . $request->email;
        
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "Too many attempts. Please try again in {$seconds} seconds."
                ], 429);
            }
            
            return back()->withErrors([
                'email' => "Too many attempts. Please try again in {$seconds} seconds."
            ]);
        }

        // Kirim reset link
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            RateLimiter::hit($key, 3600); // 1 jam
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => __($status)
                ]);
            }
            
            return back()->with('success', __($status));
        }

        // Jika gagal
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => __($status)
            ], 400);
        }

        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }
}