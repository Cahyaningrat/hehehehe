<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WorkspaceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $workspaces = $request->user()
            ->workspaces()
            ->with('owner')
            ->orderBy('pivot_joined_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $workspaces
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $workspace = Workspace::create([
                'name'        => $request->name,
                'description' => $request->description,
                'owner_id'    => $request->user()->id,
            ]);

            // Attach owner sebagai member
            $workspace->users()->attach($request->user()->id, [
                'role_id'   => 1, // default role (misal owner/admin)
                'joined_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Workspace created successfully',
                'data'    => $workspace
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to create workspace',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function show(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $workspace->load(['owner', 'users'])
        ]);
    }

    public function update(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('update', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name'        => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'logo'        => 'sometimes|image|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('workspaces', 'public');
        }

        $workspace->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Workspace updated successfully',
            'data'    => $workspace
        ]);
    }

    public function destroy(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('delete', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        DB::transaction(function () use ($workspace) {
            $workspace->users()->detach();
            $workspace->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Workspace deleted successfully'
        ]);
    }

    public function switch(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        session(['current_workspace_id' => $workspace->id]);

        return response()->json([
            'success' => true,
            'message' => 'Switched to workspace: ' . $workspace->name,
            'data'    => $workspace
        ]);
    }

    public function users(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data'    => $workspace->users()->with('roles')->get()
        ]);
    }

    public function invite(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('manage', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'email'   => 'required|email|exists:users,email',
            'role_id' => 'required|exists:roles,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if ($workspace->users()->where('user_id', $user->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'User already in workspace'
            ], 400);
        }

        $workspace->users()->attach($user->id, [
            'role_id'   => $request->role_id,
            'joined_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User invited successfully'
        ]);
    }

    public function removeUser(Request $request, Workspace $workspace, int $userId): JsonResponse
    {
        if (!$request->user()->can('manage', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $workspace->users()->detach($userId);

        return response()->json([
            'success' => true,
            'message' => 'User removed successfully'
        ]);
    }

    public function leave(Request $request, Workspace $workspace): JsonResponse
    {
        if ($workspace->owner_id === $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Owner cannot leave workspace'
            ], 400);
        }

        $workspace->users()->detach($request->user()->id);

        return response()->json([
            'success' => true,
            'message' => 'Left workspace successfully'
        ]);
    }

    public function transferOwnership(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('update', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        if (!$workspace->users()->where('user_id', $request->user_id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'User is not a member of this workspace'
            ], 400);
        }

        $workspace->update([
            'owner_id' => $request->user_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ownership transferred successfully'
        ]);
    }
}
