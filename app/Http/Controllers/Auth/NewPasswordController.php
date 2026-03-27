<?php
// app/Http/Controllers/Auth/NewPasswordController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class NewPasswordController extends Controller
{
    /**
     * Reset the user's password.
     */
    public function store(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                // Log aktivitas reset password
                activity()
                    ->performedOn($user)
                    ->log('Password reset successfully');
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your password has been reset successfully.'
                ]);
            }
            
            return redirect()->route('login')->with('success', 'Your password has been reset successfully.');
        }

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