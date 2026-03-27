<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Show profile page
     */
    public function show()
    {
        $user = Auth::user()->load(['workspaces', 'socialAccounts']);
        
        $stats = [
            'total_projects' => $user->projects()->count(),
            'total_tasks' => $user->assignedTasks()->count(),
            'completed_tasks' => $user->assignedTasks()->whereNotNull('completed_at')->count(),
            'workspaces_count' => $user->workspaces()->count(),
        ];

        return view('profile.show', compact('user', 'stats'));
    }

    /**
     * Show edit profile form
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Regular profile update (no avatar)
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'timezone' => ['nullable', 'string', 'timezone'],
        ]);

        // Check if email has changed
        $emailChanged = $user->email !== $validated['email'];
        
        // Update user
        $user->update($validated);
        
        // Reset email verification if email changed
        if ($emailChanged) {
            $user->email_verified_at = null;
            $user->save();
            
            // Send email verification notification
            $user->sendEmailVerificationNotification();
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated! Please verify your new email address.'
                ]);
            }
            
            return redirect()->route('profile.show')
                ->with('success', 'Profile updated! Please verify your new email address.');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!'
            ]);
        }

        return redirect()->route('profile.show')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Upload avatar (AJAX with crop)
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048']
        ]);

        $user = Auth::user();

        // Delete old avatar
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Store new avatar with unique name
        $extension = $request->file('avatar')->getClientOriginalExtension();
        $filename = 'avatar_' . $user->id . '_' . time() . '.' . $extension;
        $path = $request->file('avatar')->storeAs('avatars', $filename, 'public');

        $user->avatar = $path;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Avatar updated successfully.',
            'avatar_url' => Storage::url($path)
        ]);
    }

    /**
     * Remove avatar (AJAX)
     */
    public function removeAvatar(Request $request)
    {
        $user = Auth::user();

        if (!$user->avatar) {
            return response()->json([
                'success' => false,
                'message' => 'No avatar to remove.'
            ], 404);
        }

        Storage::disk('public')->delete($user->avatar);
        $user->avatar = null;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Avatar removed successfully.'
        ]);
    }

    /**
     * Show change password form
     */
    public function passwordForm()
    {
        return view('profile.password');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('profile.show')
            ->with('success', 'Password changed successfully!');
    }

    /**
     * Show delete account confirmation form
     */
    public function deleteForm()
    {
        return view('profile.delete');
    }

    /**
     * Delete account
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
            'confirmation' => ['required', 'accepted'],
        ]);

        $user = Auth::user();
        
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        
        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Your account has been deleted. We\'re sorry to see you go!');
    }

    /**
     * Get user activity stats
     */
    public function stats()
    {
        $user = Auth::user();
        
        $stats = [
            'total_projects' => $user->projects()->count(),
            'total_tasks' => $user->assignedTasks()->count(),
            'completed_tasks' => $user->assignedTasks()->whereNotNull('completed_at')->count(),
            'pending_tasks' => $user->assignedTasks()->whereNull('completed_at')->count(),
            'workspaces_count' => $user->workspaces()->count(),
            'member_since' => $user->created_at->format('F Y'),
            'last_login' => $user->last_login_at ? $user->last_login_at->diffForHumans() : null,
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Update notification preferences
     */
    public function updateNotifications(Request $request)
    {
        $validated = $request->validate([
            'email_notifications' => ['boolean'],
            'push_notifications' => ['boolean'],
            'task_assigned' => ['boolean'],
            'task_completed' => ['boolean'],
            'workspace_invites' => ['boolean'],
        ]);

        $user = Auth::user();
        
        $preferences = $user->notification_preferences ?? [];
        $preferences = array_merge($preferences, $validated);
        
        $user->notification_preferences = $preferences;
        $user->save();

        return redirect()->back()
            ->with('success', 'Notification preferences updated!');
    }

    /**
     * Update theme preference
     */
    public function updateTheme(Request $request)
    {
        $validated = $request->validate([
            'theme' => ['required', 'in:light,dark,system']
        ]);

        $user = Auth::user();
        $user->theme = $validated['theme'];
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Theme updated successfully.'
        ]);
    }

    /**
     * Update language preference
     */
    public function updateLanguage(Request $request)
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', 'in:en,id,es,fr']
        ]);

        $user = Auth::user();
        $user->locale = $validated['locale'];
        $user->save();

        app()->setLocale($validated['locale']);
        
        return redirect()->back()
            ->with('success', 'Language preference updated!');
    }

    /**
     * Export user data
     */
    public function exportData()
    {
        $user = Auth::user();
        
        $data = [
            'user' => $user->toArray(),
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'timezone' => $user->timezone,
                'created_at' => $user->created_at,
            ],
            'workspaces' => $user->workspaces()->get()->toArray(),
            'projects' => $user->projects()->get()->toArray(),
            'tasks' => $user->assignedTasks()->get()->toArray(),
            'activity_logs' => $user->activityLogs()->limit(100)->get()->toArray(),
        ];
        
        $filename = 'user_data_' . $user->id . '_' . now()->format('Y-m-d') . '.json';
        
        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT);
        }, $filename, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    /**
     * Update user activity (last seen)
     */
    public function updateActivity()
    {
        $user = Auth::user();
        $user->last_activity_at = now();
        $user->save();
        
        return response()->json([
            'success' => true,
            'last_activity' => $user->last_activity_at
        ]);
    }
}