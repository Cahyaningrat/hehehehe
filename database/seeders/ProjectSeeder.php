<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Workspace;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workspaces = Workspace::all();
        $users = User::all();

        if ($workspaces->isEmpty() || $users->isEmpty()) {
            $this->command->error('Workspaces or Users not found! Please run WorkspaceSeeder and UserSeeder first.');
            return;
        }

        $projectNames = [
            'Website Redesign',
            'Mobile App Development',
            'Marketing Campaign',
            'Product Launch',
            'Customer Portal',
            'API Integration',
            'Database Migration',
            'Security Audit',
            'Performance Optimization',
            'Documentation Update',
        ];

        $descriptions = [
            'Redesign company website with modern UI/UX',
            'Develop cross-platform mobile application',
            'Q1 marketing campaign for new product',
            'Plan and execute new product launch',
            'Build customer self-service portal',
            'Integrate third-party APIs',
            'Migrate database to new infrastructure',
            'Conduct security audit and fix vulnerabilities',
            'Optimize application performance',
            'Update technical documentation',
        ];

        $colors = ['blue', 'purple', 'green', 'orange', 'red', 'teal', 'indigo', 'pink', 'yellow', 'gray'];

        foreach ($workspaces as $workspace) {
            // Get users in this workspace
            $workspaceUsers = $workspace->users;
            
            if ($workspaceUsers->isEmpty()) {
                continue;
            }

            // Create 3-7 projects per workspace
            $projectCount = rand(3, 7);
            
            for ($i = 0; $i < $projectCount; $i++) {
                $owner = $workspaceUsers->random();
                $index = array_rand($projectNames);
                
                $status = collect(['active', 'on_hold', 'completed', 'archived'])->random();
                $startDate = now()->subDays(rand(0, 60));
                
                Project::create([
                    'workspace_id' => $workspace->id,
                    'user_id' => $owner->id, // project owner
                    'name' => $projectNames[$index] . ' ' . Str::random(4),
                    'description' => $descriptions[$index],
                    'color' => $colors[array_rand($colors)],
                    'type' => collect(['personal', 'team'])->random(),
                    'status' => $status,
                    'start_date' => $startDate,
                    'due_date' => $status === 'completed' 
                        ? $startDate->addDays(rand(10, 90)) 
                        : now()->addDays(rand(10, 90)),
                    'completed_at' => $status === 'completed' ? now()->subDays(rand(1, 30)) : null,
                ]);
            }
        }

        $this->command->info('Projects created successfully!');
    }
}