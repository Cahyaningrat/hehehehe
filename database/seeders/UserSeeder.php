<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@stackup.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'timezone' => 'Asia/Jakarta',
            'is_active' => true,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create manager user
        User::create([
            'name' => 'Manager User',
            'email' => 'manager@stackup.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'timezone' => 'Asia/Jakarta',
            'is_active' => true,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create regular users
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "User {$i}",
                'email' => "user{$i}@stackup.test",
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'timezone' => 'Asia/Jakarta',
                'is_active' => true,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Create inactive user
        User::create([
            'name' => 'Inactive User',
            'email' => 'inactive@stackup.test',
            'password' => Hash::make('password'),
            'email_verified_at' => null,
            'timezone' => 'Asia/Jakarta',
            'is_active' => false,
            'status' => 'inactive',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}