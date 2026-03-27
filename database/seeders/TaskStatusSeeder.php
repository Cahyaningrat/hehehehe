<?php

namespace Database\Seeders;

use App\Models\TaskStatus;
use App\Models\Workspace;
use Illuminate\Database\Seeder;

class TaskStatusSeeder extends Seeder
{
    public function run(): void
    {
        $workspaces = Workspace::all();

        if ($workspaces->isEmpty()) {
            $this->command->error('No workspaces found! Please run WorkspaceSeeder first.');
            return;
        }

        foreach ($workspaces as $workspace) {
            $this->createStatusesForWorkspace($workspace->id);
        }
    }

    private function createStatusesForWorkspace($workspaceId)
    {
        $statuses = [
            [
                'name' => 'Backlog',
                'color' => '#9CA3AF',
                'icon' => 'archive',
                'order' => 0,
                'is_default' => true,
                'is_completed' => false,
                'type' => 'todo', // ✅ valid
            ],
            [
                'name' => 'To Do',
                'color' => '#3B82F6',
                'icon' => 'circle',
                'order' => 1,
                'is_default' => false,
                'is_completed' => false,
                'type' => 'todo', // ✅ valid
            ],
            [
                'name' => 'In Progress',
                'color' => '#F59E0B',
                'icon' => 'refresh-cw',
                'order' => 2,
                'is_default' => false,
                'is_completed' => false,
                'type' => 'in_progress', // ✅ valid
            ],
            [
                'name' => 'Review',
                'color' => '#8B5CF6',
                'icon' => 'eye',
                'order' => 3,
                'is_default' => false,
                'is_completed' => false,
                'type' => 'review', // ✅ valid
            ],
            [
                'name' => 'Done',
                'color' => '#10B981',
                'icon' => 'check-circle',
                'order' => 4,
                'is_default' => false,
                'is_completed' => true,
                'type' => 'completed', // ✅ valid
            ],
            [
                'name' => 'Debugging',
                'color' => '#EF4444',
                'icon' => 'bug',
                'order' => 5,
                'is_default' => false,
                'is_completed' => false,
                'type' => 'debugging', // ✅ valid (sesuai ENUM)
            ],
            // Opsional: bisa tambahkan status lain sesuai kebutuhan
        ];

        foreach ($statuses as $status) {
            // Validasi type sebelum insert
            $validTypes = ['todo', 'in_progress', 'review', 'completed', 'debugging'];
            
            if (!in_array($status['type'], $validTypes)) {
                $this->command->error("Invalid type '{$status['type']}' for status '{$status['name']}'");
                continue;
            }

            TaskStatus::updateOrCreate(
                [
                    'workspace_id' => $workspaceId,
                    'name' => $status['name'],
                ],
                [
                    'color' => $status['color'],
                    'icon' => $status['icon'],
                    'order' => $status['order'],
                    'is_default' => $status['is_default'],
                    'is_completed' => $status['is_completed'],
                    'type' => $status['type'],
                ]
            );
        }

        $this->command->info("Created task statuses for workspace ID: {$workspaceId}");
    }
}