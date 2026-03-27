<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->load(['workspaces', 'socialAccounts'])
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'timezone' => 'sometimes|string|timezone',
            'avatar' => 'sometimes|image|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $data = $validator->validated();

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => $user
        ]);
    }

    public function notificationSettings(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'task_assigned' => 'boolean',
            'task_completed' => 'boolean',
            'comment_mentioned' => 'boolean',
            'due_date_reminder' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $user->notification_settings = $validator->validated();
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Notification settings updated',
            'data' => $user->notification_settings
        ]);
    }

    public function theme(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'theme' => 'required|in:light,dark,system',
            'primary_color' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $user->theme = $request->theme;
        $user->primary_color = $request->primary_color;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Theme updated successfully',
            'data' => [
                'theme' => $user->theme,
                'primary_color' => $user->primary_color
            ]
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|current_password'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Account deleted successfully'
        ]);
    }

    public function activity(Request $request): JsonResponse
    {
        $activities = $request->user()
            ->activityLogs()
            ->with('workspace')
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $activities
        ]);
    }
}