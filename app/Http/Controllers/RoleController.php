<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Workspace;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    public function index(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $roles = $workspace->roles()->withCount('users')->get();

        return response()->json([
            'success' => true,
            'data' => $roles
        ]);
    }

    public function store(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('manage', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'required|array',
            'hierarchy_level' => 'integer|min:0|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $role = $workspace->roles()->create([
            'name' => $request->name,
            'description' => $request->description,
            'permissions' => $request->permissions,
            'hierarchy_level' => $request->hierarchy_level ?? 0,
            'scope' => 'workspace'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Role created successfully',
            'data' => $role
        ], 201);
    }

    public function update(Request $request, Role $role): JsonResponse
    {
        if (!$request->user()->can('manage', $role->workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($role->is_system) {
            return response()->json([
                'success' => false,
                'message' => 'System roles cannot be modified'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'sometimes|array',
            'hierarchy_level' => 'integer|min:0|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $role->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Role updated successfully',
            'data' => $role
        ]);
    }

    public function destroy(Request $request, Role $role): JsonResponse
    {
        if (!$request->user()->can('manage', $role->workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($role->is_system) {
            return response()->json([
                'success' => false,
                'message' => 'System roles cannot be deleted'
            ], 403);
        }

        if ($role->users()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete role that has users assigned'
            ], 400);
        }

        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'Role deleted successfully'
        ]);
    }

    public function permissions(Request $request, Role $role): JsonResponse
    {
        if (!$request->user()->can('view', $role->workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $role->permissions
        ]);
    }

    public function updatePermissions(Request $request, Role $role): JsonResponse
    {
        if (!$request->user()->can('manage', $role->workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($role->is_system) {
            return response()->json([
                'success' => false,
                'message' => 'System role permissions cannot be modified'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'permissions' => 'required|array',
            'mode' => 'required|in:replace,add,remove'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        switch ($request->mode) {
            case 'replace':
                $role->permissions = $request->permissions;
                break;
            case 'add':
                $role->permissions = array_unique(array_merge($role->permissions, $request->permissions));
                break;
            case 'remove':
                $role->permissions = array_diff($role->permissions, $request->permissions);
                break;
        }

        $role->save();

        return response()->json([
            'success' => true,
            'message' => 'Permissions updated successfully',
            'data' => $role->permissions
        ]);
    }

    public function assignToUser(Request $request, Role $role): JsonResponse
    {
        if (!$request->user()->can('manage', $role->workspace)) {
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
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::find($request->user_id);

        if (!$role->workspace->hasUser($user)) {
            return response()->json([
                'success' => false,
                'message' => 'User is not a member of this workspace'
            ], 400);
        }

        $role->workspace->users()->updateExistingPivot($user->id, [
            'role_id' => $role->id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Role assigned to user successfully'
        ]);
    }

    public function users(Request $request, Role $role): JsonResponse
    {
        if (!$request->user()->can('view', $role->workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $users = $role->workspaceUsers()->with('user')->get()->pluck('user');

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }
}