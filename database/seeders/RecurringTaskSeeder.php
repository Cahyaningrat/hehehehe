<?php

namespace Database\Seeders;

use App\Models\RecurringTask;
use App\Models\Workspace;
use App\Models\User;
use App\Models\TaskStatus;
use App\Models\TaskPriority;
use Illuminate\Database\Seeder;

class RecurringTaskSeeder extends Seeder
{
    public function run(): void
    {
        $workspaces = Workspace::all();
        $users = User::all();

        if ($workspaces->isEmpty()) {
            return;
        }

        foreach ($workspaces as $workspace) {
            $status = TaskStatus::where('workspace_id', $workspace->id)->inRandomOrder()->first();
            $priority = TaskPriority::where('workspace_id', $workspace->id)->inRandomOrder()->first();
            $creator = $users->random();

            if (!$status) {
                continue;
            }

            // ✅ GUNAKAN JSON FIELD, BUKAN RELASI
            $assigneeIds = $users->take(3)->pluck('id')->toArray();

            // Daily recurring task
            RecurringTask::create([
                'workspace_id' => $workspace->id,
                'created_by' => $creator->id,
                'title' => 'Daily Standup Meeting',
                'description' => 'Daily team sync to discuss progress and blockers',
                'status_id' => $status->id,
                'priority_id' => $priority?->id,
                'recurrence_type' => 'daily',
                'recurrence_rule' => json_encode([
                    'type' => 'daily',
                    'interval' => 1,
                    'time' => '09:00'
                ]),
                'start_date' => now(),
                'end_date' => now()->addMonths(3),
                'task_template' => json_encode([
                    'description' => 'Daily standup meeting',
                    'estimated_hours' => 1,
                ]),
                'estimated_hours' => 1,
                'assignees' => $assigneeIds, // ✅ SIMPAN SEBAGAI JSON
                'auto_assign' => true,
                'is_active' => true,
                'last_generated_at' => null,
                'generated_count' => 0,
            ]);

            // Weekly recurring task
            RecurringTask::create([
                'workspace_id' => $workspace->id,
                'created_by' => $creator->id,
                'title' => 'Weekly Sprint Planning',
                'description' => 'Plan tasks for the upcoming sprint',
                'status_id' => $status->id,
                'priority_id' => $priority?->id,
                'recurrence_type' => 'weekly',
                'recurrence_rule' => json_encode([
                    'type' => 'weekly',
                    'interval' => 1,
                    'days' => ['Monday'],
                    'time' => '10:00'
                ]),
                'start_date' => now(),
                'end_date' => now()->addMonths(6),
                'task_template' => json_encode([
                    'description' => 'Weekly sprint planning meeting',
                    'estimated_hours' => 2,
                ]),
                'estimated_hours' => 2,
                'assignees' => $assigneeIds, // ✅ SIMPAN SEBAGAI JSON
                'auto_assign' => true,
                'is_active' => true,
                'last_generated_at' => null,
                'generated_count' => 0,
            ]);
        }
    }
}