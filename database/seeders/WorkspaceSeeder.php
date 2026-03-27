<?php

namespace Database\Seeders;

use App\Models\Workspace;
use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkspaceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $adminRole = Role::where('name', 'Workspace Admin')->first();
        $memberRole = Role::where('name', 'Member')->first();

        if ($users->isEmpty() || !$adminRole || !$memberRole) {
            $this->command->error('Users or roles not found!');
            return;
        }

        // =====================================================
        // 1. WORKSPACE TIM UTAMA (id = 1) - WAJIB ADA
        // =====================================================
        $teamWorkspace = Workspace::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'Team Workspace',
                'slug' => 'team-workspace',
                'description' => 'Main collaboration workspace for the team',
                'owner_id' => $users->first()->id,
                'is_active' => true,
                'max_users' => 100,
                'plan' => 'premium',
                'settings' => [
                    'personal' => false,
                    'default_view' => 'board',
                ],
            ]
        );

        // Tambahkan semua user ke workspace tim (id=1)
        foreach ($users as $user) {
            $exists = $teamWorkspace->users()->where('user_id', $user->id)->exists();
            if (!$exists) {
                $teamWorkspace->users()->attach($user->id, [
                    'role_id' => $user->id === $users->first()->id ? $adminRole->id : $memberRole->id,
                    'status' => 'active',
                    'joined_at' => now(),
                ]);
            }
        }

        $this->command->info("Team workspace (id=1) created with " . $teamWorkspace->users()->count() . " members");

        // =====================================================
        // 2. WORKSPACE PERSONAL (untuk setiap user)
        // =====================================================
        foreach ($users as $user) {
            // Cek apakah sudah punya workspace personal
            $personalExists = Workspace::where('owner_id', $user->id)
                ->where('settings->personal', true)
                ->exists();
            
            if (!$personalExists) {
                $personalWorkspace = Workspace::create([
                    'name' => "{$user->name}'s Workspace",
                    'slug' => Str::slug($user->name) . '-workspace-' . Str::random(6),
                    'description' => "Personal workspace for {$user->name}",
                    'owner_id' => $user->id,
                    'is_active' => true,
                    'max_users' => 10,
                    'plan' => 'free',
                    'settings' => [
                        'personal' => true,
                        'default_view' => 'board',
                    ],
                ]);

                // Attach user sebagai admin di workspace personal
                $personalWorkspace->users()->attach($user->id, [
                    'role_id' => $adminRole->id,
                    'status' => 'active',
                    'joined_at' => now(),
                ]);
                
                $this->command->info("Personal workspace created for user: {$user->name}");
            }
        }

        // =====================================================
        // 3. WORKSPACE TAMBAHAN (Opsional)
        // =====================================================
        
        // Development Team Workspace (opsional)
        $devWorkspace = Workspace::firstOrCreate(
            ['slug' => 'development-team'],
            [
                'name' => 'Development Team',
                'description' => 'Development team workspace',
                'owner_id' => $users->first()->id,
                'is_active' => true,
                'max_users' => 25,
                'plan' => 'premium',
                'settings' => [
                    'personal' => false,
                    'default_view' => 'board',
                ],
            ]
        );
        
        // Marketing Team Workspace (opsional)
        $marketingWorkspace = Workspace::firstOrCreate(
            ['slug' => 'marketing-team'],
            [
                'name' => 'Marketing Team',
                'description' => 'Marketing team workspace',
                'owner_id' => $users->skip(1)->first()->id ?? $users->first()->id,
                'is_active' => true,
                'max_users' => 15,
                'plan' => 'basic',
                'settings' => [
                    'personal' => false,
                    'default_view' => 'list',
                ],
            ]
        );

        // Tambahkan user ke development workspace
        $devUsers = $users->take(5);
        foreach ($devUsers as $user) {
            $exists = $devWorkspace->users()->where('user_id', $user->id)->exists();
            if (!$exists) {
                $devWorkspace->users()->attach($user->id, [
                    'role_id' => $user->id === $devWorkspace->owner_id ? $adminRole->id : $memberRole->id,
                    'status' => 'active',
                    'joined_at' => now(),
                ]);
            }
        }
        
        $this->command->info('Additional workspaces created successfully!');
    }
}