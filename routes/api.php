<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\VerifyEmailController;

// Public routes (no auth required)
Route::prefix('auth')->group(function () {
    // Register
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register');

    // Login
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login');

    // Password Reset
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');

    // Email Verification
    Route::get('/verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware(['throttle:6,1'])
        ->name('verification.send');
});

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // User info
    Route::get('/user', [AuthenticatedSessionController::class, 'me']);
    
    // // Logout
    // Route::post('/auth/logout', [AuthenticatedSessionController::class, 'destroy'])
    //     ->name('logout');
    
    // Test route
    Route::get('/test', function() {
        return response()->json([
            'success' => true,
            'message' => 'API is working',
            'user' => auth()->user()
        ]);
    });
});