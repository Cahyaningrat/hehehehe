<?php

namespace Database\Seeders;

use App\Models\Tag;
use App\Models\Workspace;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workspaces = Workspace::all();

        $tags = [
            ['name' => 'Bug', 'color' => '#EF4444', 'icon' => 'bug'],
            ['name' => 'Feature', 'color' => '#10B981', 'icon' => 'star'],
            ['name' => 'Documentation', 'color' => '#3B82F6', 'icon' => 'book'],
            ['name' => 'Design', 'color' => '#8B5CF6', 'icon' => 'pen-tool'],
            ['name' => 'Frontend', 'color' => '#F59E0B', 'icon' => 'layout'],
            ['name' => 'Backend', 'color' => '#6366F1', 'icon' => 'server'],
            ['name' => 'Database', 'color' => '#EC4899', 'icon' => 'database'],
            ['name' => 'DevOps', 'color' => '#14B8A6', 'icon' => 'cloud'],
            ['name' => 'Testing', 'color' => '#F97316', 'icon' => 'check-square'],
            ['name' => 'Urgent', 'color' => '#DC2626', 'icon' => 'alert-circle'],
            ['name' => 'Client', 'color' => '#7C3AED', 'icon' => 'user'],
            ['name' => 'Internal', 'color' => '#6B7280', 'icon' => 'users'],
        ];

        foreach ($workspaces as $workspace) {
            foreach ($tags as $tag) {
                Tag::create([
                    'workspace_id' => $workspace->id,
                    'name' => $tag['name'],
                    'color' => $tag['color'],
                    'icon' => $tag['icon'],
                    'description' => "Tasks related to {$tag['name']}",
                    'is_active' => true,
                ]);
            }
        }
    }
}