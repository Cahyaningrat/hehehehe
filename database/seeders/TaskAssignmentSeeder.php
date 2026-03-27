<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Task;
use App\Models\User;

class TaskAssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua tasks
        $tasks = Task::all();
        
        // Ambil semua users (kecuali yang sudah tidak aktif)
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->info('No users found. Please run UserSeeder first.');
            return;
        }
        
        foreach ($tasks as $task) {
            // Assign task ke 1-2 user secara random
            $assigneeCount = rand(1, 2);
            $assignedUsers = $users->random($assigneeCount);
            
            foreach ($assignedUsers as $user) {
                // Cek apakah sudah ada assignment untuk task dan user ini
                $exists = DB::table('task_assignments')
                    ->where('task_id', $task->id)
                    ->where('user_id', $user->id)
                    ->exists();
                
                if (!$exists) {
                    DB::table('task_assignments')->insert([
                        'task_id' => $task->id,
                        'user_id' => $user->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
        
        $this->command->info('Task assignments seeded successfully!');
    }
}