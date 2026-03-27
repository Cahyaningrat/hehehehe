<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Workspace;
use App\Models\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 'active'
        ]);

        // Create personal workspace for new user
        $this->createPersonalWorkspace($user);

        event(new Registered($user));

        // Create token for API authentication
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'created_at' => $user->created_at,
                ],
                'token' => $token,
                'token_type' => 'Bearer'
            ]
        ], 201);
    }

    /**
     * Create personal workspace for new user
     */
    private function createPersonalWorkspace(User $user): void
    {
        // Buat workspace personal
        $workspace = Workspace::create([
            'name' => $user->name . "'s Workspace",
            'slug' => Str::slug($user->name) . '-' . Str::random(6),
            'owner_id' => $user->id,
            'plan' => 'free',
            'max_users' => 10,
            'settings' => [
                'personal' => true,
                'default_view' => 'board'
            ]
        ]);

        // Ambil role Workspace Admin
        $adminRole = Role::where('name', 'Workspace Admin')->first();
        
        if (!$adminRole) {
            // Buat role default jika belum ada
            $adminRole = Role::create([
                'name' => 'Workspace Admin',
                'description' => 'Workspace administrator',
                'is_system' => true,
                'permissions' => ['*'],
                'scope' => 'workspace',
                'hierarchy_level' => 90
            ]);
        }

        // Attach user ke workspace dengan role admin
        $workspace->users()->attach($user->id, [
            'role_id' => $adminRole->id,
            'status' => 'active',
            'joined_at' => now()
        ]);
    }
}