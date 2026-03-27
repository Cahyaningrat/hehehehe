<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use App\Models\TaskStatus;
use App\Models\TaskPriority;
use App\Models\Tag;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $workspaces = Workspace::all();
        $users = User::all();

        if ($workspaces->isEmpty()) {
            $this->command->error('No workspaces found!');
            return;
        }

        // ✅ TASK TYPE YANG VALID SESUAI MIGRASI
        $validTaskTypes = ['task', 'bug', 'feature', 'improvement', 'king'];

        foreach ($workspaces as $workspace) {
            $statuses = TaskStatus::where('workspace_id', $workspace->id)->get();
            $priorities = TaskPriority::where('workspace_id', $workspace->id)->get();
            $tags = Tag::where('workspace_id', $workspace->id)->get();
            $projects = Project::where('workspace_id', $workspace->id)->get();

            if ($statuses->isEmpty() || $priorities->isEmpty()) {
                $this->command->warn("Skipping workspace {$workspace->id}: No statuses or priorities");
                continue;
            }

            for ($i = 1; $i <= 20; $i++) {
                $status = $statuses->random();
                $priority = $priorities->random();
                $assignee = $users->random();
                $creator = $users->random();
                $project = $projects->isNotEmpty() ? $projects->random() : null;

                // ✅ PILIH TASK TYPE YANG VALID (jangan 'epic')
                $taskType = $validTaskTypes[array_rand($validTaskTypes)];

                // ✅ PILIH PRIVACY YANG VALID
                $validPrivacy = ['public', 'private', 'team'];
                $privacy = $validPrivacy[array_rand($validPrivacy)];

                $taskData = [
                    'task_number' => 'TASK-' . now()->format('Y') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'workspace_id' => $workspace->id,
                    'title' => 'Sample Task ' . $i,
                    'description' => 'This is a sample task description',
                    'content' => 'Detailed content for task ' . $i,
                    'status_id' => $status->id,
                    'priority_id' => $priority->id,
                    'created_by' => $creator->id,
                    'parent_id' => null,
                    'estimated_hours' => rand(2, 40),
                    'actual_hours' => 0,
                    'story_points' => rand(1, 8),
                    'start_date' => now()->subDays(rand(0, 10))->format('Y-m-d'),
                    'due_date' => now()->addDays(rand(5, 30))->format('Y-m-d'),
                    'completed_at' => $status->is_completed ? now()->subDays(rand(1, 5)) : null,
                    'archived_at' => null,
                    'progress' => $status->is_completed ? 100 : rand(0, 80),
                    'progress_type' => 'manual',
                    'project_id' => $project?->id,
                    'sprint_id' => null,
                    'task_type' => $taskType, // ✅ VALID: task/bug/feature/improvement/king
                    'privacy' => $privacy, // ✅ VALID: public/private/team
                    'custom_fields' => null,
                    'dependencies' => null,
                    'score' => rand(0, 100) / 10,
                    'order' => $i * 10,
                ];

                try {
                    $task = Task::create($taskData);

                    // Assign user
                    $task->assignees()->attach($assignee->id, [
                        'role' => 'assignee',
                        'assigned_by' => $creator->id,
                        'assigned_at' => now(),
                        'is_primary' => true,
                    ]);

                    // Add random tags
                    if ($tags->isNotEmpty()) {
                        $randomTags = $tags->random(min(3, $tags->count()));
                        $task->tags()->attach($randomTags->pluck('id'));
                    }

                    // Create task score
                    $task->scores()->create([
                        'urgency_score' => rand(0, 100) / 10,
                        'importance_score' => rand(0, 100) / 10,
                        'complexity_score' => rand(0, 100) / 10,
                        'dependency_score' => rand(0, 100) / 10,
                        'freshness_score' => rand(0, 100) / 10,
                        'final_score' => rand(0, 100) / 10,
                        'score_components' => json_encode(['source' => 'seeder']),
                        'calculated_at' => now(),
                    ]);

                } catch (\Exception $e) {
                    $this->command->error("Failed to create task: " . $e->getMessage());
                }
            }
        }

        $this->command->info('Tasks created successfully!');
    }
}