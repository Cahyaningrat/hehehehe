<?php

namespace Database\Seeders;

use App\Models\TaskPriority;
use App\Models\Workspace;
use Illuminate\Database\Seeder;

class TaskPrioritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workspaces = Workspace::all();

        if ($workspaces->isEmpty()) {
            // Jika belum ada workspace, buat priority default tanpa relasi workspace
            $this->createDefaultPriorities(null);
        } else {
            foreach ($workspaces as $workspace) {
                $this->createDefaultPriorities($workspace->id);
            }
        }
    }

    private function createDefaultPriorities($workspaceId = null)
    {
        $priorities = [
            [
                'name' => 'Low',
                'color' => '#10B981',
                'icon' => 'arrow-down',
                'level' => 10,
                'order' => 0,
                'is_default' => true,
            ],
            [
                'name' => 'Medium',
                'color' => '#F59E0B',
                'icon' => 'minus',
                'level' => 50,
                'order' => 1,
                'is_default' => false,
            ],
            [
                'name' => 'High',
                'color' => '#EF4444',
                'icon' => 'arrow-up',
                'level' => 80,
                'order' => 2,
                'is_default' => false,
            ],
            [
                'name' => 'Urgent',
                'color' => '#DC2626',
                'icon' => 'alert-triangle',
                'level' => 100,
                'order' => 3,
                'is_default' => false,
            ],
            [
                'name' => 'Critical',
                'color' => '#7F1D1D',
                'icon' => 'alert-octagon',
                'level' => 100,
                'order' => 4,
                'is_default' => false,
            ],
        ];

        foreach ($priorities as $priority) {
            TaskPriority::create(array_merge($priority, ['workspace_id' => $workspaceId]));
        }
    }
}