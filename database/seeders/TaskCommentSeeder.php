<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskCommentSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = Task::all();
        $users = User::all();

        if ($tasks->isEmpty()) {
            return;
        }

        $comments = [
            'Great progress on this task!',
            'I have a question about the implementation.',
            'Please review when you have time.',
        ];

        foreach ($tasks->take(20) as $task) {
            $commentCount = rand(3, 8);
            
            for ($i = 0; $i < $commentCount; $i++) {
                $user = $users->random();
                $createdAt = now()->subDays(rand(0, 10))->subHours(rand(0, 12));

                $comment = Comment::create([
                    'task_id' => $task->id,
                    'user_id' => $user->id,
                    'parent_id' => null,
                    'content' => $comments[array_rand($comments)],
                    'mentions' => rand(0, 1) ? json_encode([$users->random()->id]) : null, // ✅ json
                    'attachments' => null,
                    'is_edited' => rand(0, 1),
                    'edited_at' => rand(0, 1) ? now() : null,
                    'is_pinned' => false,
                    'pinned_at' => null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                // Add replies
                if (rand(0, 1) && $i < $commentCount - 1) {
                    $replyCount = rand(1, 3);
                    
                    for ($j = 0; $j < $replyCount; $j++) {
                        $replyUser = $users->random();
                        $replyCreatedAt = $createdAt->addMinutes(rand(5, 60));

                        Comment::create([
                            'task_id' => $task->id,
                            'user_id' => $replyUser->id,
                            'parent_id' => $comment->id,
                            'content' => 'Reply: ' . $comments[array_rand($comments)],
                            'mentions' => null,
                            'attachments' => null,
                            'is_edited' => false,
                            'edited_at' => null,
                            'is_pinned' => false,
                            'pinned_at' => null,
                            'created_at' => $replyCreatedAt,
                            'updated_at' => $replyCreatedAt,
                        ]);
                    }
                }
            }
        }
    }
}