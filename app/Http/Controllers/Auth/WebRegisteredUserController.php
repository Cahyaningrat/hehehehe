<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Workspace;
use App\Models\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class WebRegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 'active'
        ]);

        // Buat workspace personal dan tambahkan ke workspace tim
        $this->setupUserWorkspaces($user);

        event(new Registered($user));

        Auth::login($user);

        // Set session workspace ke tim (default)
        session(['workspace_id' => 1]);

        return redirect('/projects')->with('success', 'Registration successful! Welcome to StackUp.');
    }

    /**
     * Setup user workspaces: personal + tim
     */
    private function setupUserWorkspaces(User $user): void
    {
        // 1. BUAT WORKSPACE PERSONAL (private)
        $personalWorkspace = Workspace::create([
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

        // Ambil role admin
        $adminRole = Role::where('name', 'Workspace Admin')->first();
        
        if (!$adminRole) {
            $adminRole = Role::create([
                'name' => 'Workspace Admin',
                'description' => 'Workspace administrator',
                'is_system' => true,
                'permissions' => ['*'],
                'scope' => 'workspace',
                'hierarchy_level' => 90
            ]);
        }

        // Attach user ke workspace personal sebagai admin
        $personalWorkspace->users()->attach($user->id, [
            'role_id' => $adminRole->id,
            'status' => 'active',
            'joined_at' => now()
        ]);

        // 2. TAMBAHKAN KE WORKSPACE TIM (workspace 1)
        $teamWorkspace = Workspace::find(1);
        
        if (!$teamWorkspace) {
            // Buat workspace tim jika belum ada
            $teamWorkspace = Workspace::create([
                'id' => 1,
                'name' => 'Team Workspace',
                'slug' => 'team-workspace',
                'owner_id' => $user->id,
                'plan' => 'free',
                'max_users' => 100,
                'settings' => [
                    'personal' => false,
                    'default_view' => 'board'
                ]
            ]);
        }
        
        // Ambil role member
        $memberRole = Role::where('name', 'Workspace Member')->first();
        
        if (!$memberRole) {
            $memberRole = Role::create([
                'name' => 'Workspace Member',
                'description' => 'Workspace member',
                'is_system' => true,
                'permissions' => ['view', 'create', 'edit'],
                'scope' => 'workspace',
                'hierarchy_level' => 10
            ]);
        }
        
        // Cek apakah user sudah terdaftar di workspace tim
        $exists = DB::table('workspace_user')
            ->where('user_id', $user->id)
            ->where('workspace_id', $teamWorkspace->id)
            ->exists();
        
        if (!$exists) {
            DB::table('workspace_user')->insert([
                'user_id' => $user->id,
                'workspace_id' => $teamWorkspace->id,
                'role_id' => $memberRole->id,
                'status' => 'active',
                'joined_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}