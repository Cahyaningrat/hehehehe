<?php

namespace Database\Seeders;

use App\Models\UserCapacity;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Seeder;

class UserCapacitySeeder extends Seeder
{
    public function run(): void
    {
        // Eager loading users to avoid N+1
        $workspaces = Workspace::with('users')->get();

        if ($workspaces->isEmpty()) {
            $this->command->warn('No workspaces found, skipping UserCapacitySeeder');
            return;
        }

        foreach ($workspaces as $workspace) {
            $workspaceUsers = $workspace->users;
            
            if ($workspaceUsers->isEmpty()) {
                $this->command->warn("Workspace {$workspace->id} has no users, skipping");
                continue;
            }
            
            foreach ($workspaceUsers as $user) {
                for ($i = -15; $i <= 15; $i++) {
                    $date = now()->addDays($i);
                    
                    // Cek apakah data sudah ada untuk menghindari duplikasi
                    $exists = UserCapacity::where('user_id', $user->id)
                        ->where('workspace_id', $workspace->id)
                        ->where('date', $date->format('Y-m-d'))
                        ->exists();
                    
                    if ($exists) {
                        continue;
                    }
                    
                    try {
                        UserCapacity::create([
                            'user_id' => $user->id,
                            'workspace_id' => $workspace->id,
                            'date' => $date,
                            'daily_capacity_hours' => rand(6, 10),
                            'allocated_hours' => rand(0, 8),
                            'focus_tags' => json_encode($this->getRandomFocusTags()),
                            'blocked_slots' => json_encode($this->getRandomBlockedSlots($date)),
                            'completed_tasks' => rand(0, 5),
                            'focus_score' => rand(60, 100) / 100,
                        ]);
                    } catch (\Exception $e) {
                        $this->command->error("Failed to create capacity for user {$user->id}: " . $e->getMessage());
                    }
                }
            }
        }

        $this->command->info('User capacities created successfully!');
    }

    private function getRandomFocusTags(): array
    {
        $tags = ['frontend', 'backend', 'design', 'testing', 'documentation', 'devops', 'mobile'];
        $selectedTags = [];
        
        $count = rand(1, 3);
        for ($i = 0; $i < $count; $i++) {
            $selectedTags[] = $tags[array_rand($tags)];
        }
        
        return array_unique($selectedTags);
    }

    private function getRandomBlockedSlots($date): ?array
    {
        // 30% chance to have blocked slots
        if (rand(1, 10) > 3) {
            return null;
        }
        
        $slots = [];
        $slotCount = rand(1, 2);
        
        for ($i = 0; $i < $slotCount; $i++) {
            $startHour = rand(9, 16);
            $endHour = $startHour + rand(1, 2);
            
            $slots[] = [
                'start' => $date->copy()->setTime($startHour, 0)->toDateTimeString(),
                'end' => $date->copy()->setTime($endHour, 0)->toDateTimeString(),
                'reason' => collect(['Meeting', 'Focus time', 'Break', 'Lunch', 'Training'])->random(),
            ];
        }
        
        return $slots;
    }
}