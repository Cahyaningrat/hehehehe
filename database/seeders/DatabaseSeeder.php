<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. User & Auth (tidak tergantung tabel lain)
            UserSeeder::class,
            
            // 2. Roles (tidak tergantung workspace)
            RoleSeeder::class,
            
            // 3. Workspaces (tergantung users)
            WorkspaceSeeder::class,  // ← WORKSPACE DULUAN
            
            // 4. Task Master Data (tergantung workspaces)
            TaskStatusSeeder::class,    // ← BARU STATUS
            TaskPrioritySeeder::class,  // ← BARU PRIORITY
            TagSeeder::class,            // ← BARU TAGS
            
            // 5. Projects (tergantung workspaces)
            ProjectSeeder::class,
            
            // 6. Tasks (tergantung semua di atas)
            TaskSeeder::class,
            TaskCommentSeeder::class,
            
            // 7. Recurring Tasks
            RecurringTaskSeeder::class,
            
            // 8. User Capacity
            UserCapacitySeeder::class,
            
            // // 9. Demo Data
            // DemoDataSeeder::class,
            TaskAssignmentSeeder::class,
        ]);
    }
}