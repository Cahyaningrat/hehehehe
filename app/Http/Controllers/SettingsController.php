<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    private function getWorkspace(): ?Workspace
    {
        /** @var User $user */
        $user = Auth::user();
        $wsId = $user->current_workspace_id
            ?? optional($user->workspaces()->first())->id;

        return Workspace::find($wsId);
    }

    /* ── PROFILE (GET) ── */
    public function profile()
    {
        /** @var User $user */
        $user = Auth::user();
        return view('settings.profile', compact('user'));
    }

    /* ── PROFILE (PUT) ── */
    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Check if this is avatar removal request
        if ($request->has('remove_avatar') && $request->remove_avatar) {
            return $this->removeAvatar($request);
        }

        // Regular profile update validation
        $validator = Validator::make($request->all(), [
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update basic info
        $user->name  = $request->name;
        $user->email = $request->email;

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($user->avatar) {
                $oldAvatarPath = $user->avatar;
                Storage::disk('public')->delete($oldAvatarPath);
            }
            
            // Store new avatar
            $file = $request->file('avatar');
            $extension = $file->getClientOriginalExtension();
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $extension;
            $path = $file->storeAs('avatars', $filename, 'public');
            $user->avatar = $path;
            
            // Debug: Check if file was stored
            \Log::info('Avatar uploaded', [
                'path' => $path,
                'exists' => Storage::disk('public')->exists($path),
                'url' => asset('storage/' . $path)
            ]);
        }

        // Check if email has changed
        $emailChanged = $user->isDirty('email');
        
        $user->save();
        
        // Reset email verification if email changed
        if ($emailChanged) {
            $user->email_verified_at = null;
            $user->save();
            
            // Send email verification notification
            $user->sendEmailVerificationNotification();
            
            $message = 'Profile updated! Please verify your new email address.';
        } else {
            $message = 'Profile berhasil diperbarui.';
        }

        // Handle AJAX request
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null
                ]
            ]);
        }

        return redirect()->route('settings.profile')
            ->with('success', $message);
    }

    /**
     * Remove user avatar
     */
    private function removeAvatar(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->avatar) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No avatar to remove.'
                ], 404);
            }
            
            return redirect()->back()
                ->with('error', 'No avatar to remove.');
        }

        // Delete avatar file
        Storage::disk('public')->delete($user->avatar);
        
        // Remove avatar from database
        $user->avatar = null;
        $user->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Avatar removed successfully.'
            ]);
        }

        return redirect()->back()
            ->with('success', 'Avatar berhasil dihapus.');
    }

    /**
     * Upload avatar via AJAX (separate endpoint)
     */
    public function uploadAvatar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048']
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        /** @var User $user */
        $user = Auth::user();

        // Delete old avatar
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Store new avatar
        $file = $request->file('avatar');
        $extension = $file->getClientOriginalExtension();
        $filename = 'avatar_' . $user->id . '_' . time() . '.' . $extension;
        $path = $file->storeAs('avatars', $filename, 'public');

        $user->avatar = $path;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Avatar uploaded successfully.',
            'data' => [
                'avatar_url' => asset('storage/' . $path),
                'avatar_path' => $path
            ]
        ]);
    }

    /* ── WORKSPACE (GET) ── */
    public function workspace()
    {
        /** @var User $user */
        $user = Auth::user();
        $workspace = $this->getWorkspace();

        return view('settings.workspace', compact('user', 'workspace'));
    }

    /* ── WORKSPACE (PUT) ── */
    public function updateWorkspace(Request $request)
    {
        $workspace = $this->getWorkspace();

        if (!$workspace) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Workspace tidak ditemukan.'
                ], 404);
            }
            
            return back()->with('error', 'Workspace tidak ditemukan.');
        }

        // Check if this is logo removal request
        if ($request->has('remove_logo') && $request->remove_logo) {
            return $this->removeWorkspaceLogo($request);
        }

        $validator = Validator::make($request->all(), [
            'workspace_name' => 'required|string|max:255',
            'timezone'       => 'nullable|string|max:100',
            'work_start'     => 'nullable|string|max:5',
            'work_end'       => 'nullable|string|max:5',
            'work_days'      => 'nullable|array',
            'work_days.*'    => 'string|in:Mon,Tue,Wed,Thu,Fri,Sat,Sun',
            'logo'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update workspace name
        $workspace->name = $request->workspace_name;

        // Update optional fields
        if ($request->filled('timezone')) {
            $workspace->timezone = $request->timezone;
        }
        
        if ($request->filled('work_start')) {
            $workspace->work_start = $request->work_start;
        }
        
        if ($request->filled('work_end')) {
            $workspace->work_end = $request->work_end;
        }
        
        if ($request->has('work_days') && is_array($request->work_days)) {
            $workspace->work_days = $request->work_days; // Model cast will handle JSON
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($workspace->logo) {
                Storage::disk('public')->delete($workspace->logo);
            }
            
            // Store new logo
            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $filename = 'logo_' . $workspace->id . '_' . time() . '.' . $extension;
            $path = $file->storeAs('logos', $filename, 'public');
            $workspace->logo = $path;
        }

        $workspace->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Workspace berhasil diperbarui.',
                'data' => [
                    'name' => $workspace->name,
                    'timezone' => $workspace->timezone,
                    'work_start' => $workspace->work_start,
                    'work_end' => $workspace->work_end,
                    'work_days' => $workspace->work_days,
                    'logo' => $workspace->logo ? asset('storage/' . $workspace->logo) : null
                ]
            ]);
        }

        return redirect()->route('settings.workspace')
            ->with('workspace_success', 'Workspace berhasil diperbarui.');
    }

    /**
     * Remove workspace logo
     */
    public function removeWorkspaceLogo(Request $request)
    {
        $workspace = $this->getWorkspace();

        if (!$workspace) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Workspace tidak ditemukan.'
                ], 404);
            }
            
            return redirect()->back()->with('error', 'Workspace tidak ditemukan.');
        }

        if (!$workspace->logo) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No logo to remove.'
                ], 404);
            }
            
            return redirect()->back()->with('error', 'No logo to remove.');
        }

        // Delete logo file
        Storage::disk('public')->delete($workspace->logo);
        
        // Remove logo from database
        $workspace->logo = null;
        $workspace->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Logo berhasil dihapus.'
            ]);
        }

        return redirect()->back()
            ->with('workspace_success', 'Logo berhasil dihapus.');
    }

    /* ── ROLES (GET) ── */
    public function roles()
    {
        /** @var User $user */
        $user = Auth::user();
        $workspace = $this->getWorkspace();

        return view('settings.roles', compact('user', 'workspace'));
    }

    /* ── NOTIFICATIONS (GET) ── */
    public function notifications()
    {
        /** @var User $user */
        $user = Auth::user();

        return view('settings.notifications', compact('user'));
    }

    /**
     * Update notification preferences
     */
    public function updateNotifications(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'task_assigned' => 'boolean',
            'task_completed' => 'boolean',
            'workspace_invites' => 'boolean',
            'mentions' => 'boolean',
            'due_date_reminders' => 'boolean',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $preferences = $user->notification_preferences ?? [];
        $preferences = array_merge($preferences, $validator->validated());
        
        $user->notification_preferences = $preferences;
        $user->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification preferences updated.'
            ]);
        }

        return redirect()->back()
            ->with('success', 'Notification preferences updated.');
    }

    /**
     * Switch workspace
     */
    public function switchWorkspace(Request $request, $workspaceId)
    {
        /** @var User $user */
        $user = Auth::user();
        
        $workspace = $user->workspaces()->find($workspaceId);
        
        if (!$workspace) {
            return response()->json([
                'success' => false,
                'message' => 'Workspace not found.'
            ], 404);
        }

        $user->current_workspace_id = $workspaceId;
        $user->save();

        session(['current_workspace_id' => $workspaceId]);

        return response()->json([
            'success' => true,
            'message' => 'Workspace switched successfully.',
            'data' => [
                'workspace' => $workspace
            ]
        ]);
    }

    /**
     * Get workspace settings
     */
    public function getWorkspaceSettings(Request $request)
    {
        $workspace = $this->getWorkspace();

        if (!$workspace) {
            return response()->json([
                'success' => false,
                'message' => 'Workspace not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'name' => $workspace->name,
                'timezone' => $workspace->timezone,
                'work_start' => $workspace->work_start,
                'work_end' => $workspace->work_end,
                'work_days' => $workspace->work_days,
                'logo' => $workspace->logo ? asset('storage/' . $workspace->logo) : null,
                'plan' => $workspace->plan,
                'max_users' => $workspace->max_users,
                'total_users' => $workspace->total_users
            ]
        ]);
    }
}