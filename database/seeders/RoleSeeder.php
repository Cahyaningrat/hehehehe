<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Role untuk workspace (yang dibutuhkan)
        $roles = [
            [
                'id' => 1,
                'name' => 'Workspace Admin',
                'description' => 'Workspace administrator',
                'is_system' => true,
                'permissions' => json_encode(['*']),
                'scope' => 'workspace',
                'hierarchy_level' => 90,
            ],
            [
                'id' => 2,
                'name' => 'Workspace Manager',
                'description' => 'Workspace manager',
                'is_system' => true,
                'permissions' => json_encode(['view', 'create', 'edit', 'delete']),
                'scope' => 'workspace',
                'hierarchy_level' => 50,
            ],
            [
                'id' => 3,
                'name' => 'Member',
                'description' => 'Regular workspace member',
                'is_system' => true,
                'permissions' => json_encode(['view', 'create', 'edit']),
                'scope' => 'workspace',
                'hierarchy_level' => 10,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['id' => $role['id']],
                $role
            );
        }
    }
}