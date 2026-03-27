<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkloadController extends Controller
{
    private function workspaceId(): ?int
    {
        $user = Auth::user();
        
        if (!$user) {
            return null;
        }
        
        return $user->current_workspace_id
            ?? optional($user->workspaces()->first())->id;
    }

    public function index(Request $request)
    {
        $wsId = $this->workspaceId();
        $selectedProjectId = $request->get('project_id');
        
        $members = collect();
        $projects = collect();
        $selectedProject = null;
        $projectStats = [];
        
        if (!$wsId) {
            return view('workload.index', compact('members', 'projects', 'selectedProjectId', 'selectedProject', 'projectStats'))
                ->with('error', 'No workspace found.');
        }
        
        // Ambil semua project di workspace
        $projects = Project::where('workspace_id', $wsId)
            ->orderBy('name')
            ->get(['id', 'name', 'color', 'description']);
        
        // ========== BUILD QUERY ==========
        $memberQuery = DB::table('project_members')
            ->join('projects', 'project_members.project_id', '=', 'projects.id')
            ->where('projects.workspace_id', $wsId);
        
        $taskQuery = Task::where('workspace_id', $wsId)
            ->whereNull('archived_at')
            ->with(['assignees', 'status', 'project']);
        
        // Apply project filter if selected
        if ($selectedProjectId) {
            $memberQuery->where('project_members.project_id', $selectedProjectId);
            $taskQuery->where('project_id', $selectedProjectId);
            
            $selectedProject = Project::find($selectedProjectId);
        }
        
        // Get member IDs
        $memberIds = $memberQuery->pluck('project_members.user_id')->unique()->toArray();
        
        // Get tasks
        $tasks = $taskQuery->get();
        
        // Calculate stats
        $projectStats = [
            'total_members' => count($memberIds),
            'total_tasks' => $tasks->count(),
            'completed_tasks' => $tasks->where('status.is_completed', true)->count(),
            'active_tasks' => $tasks->where('status.is_completed', false)->count(),
        ];
        
        // Get users data
        if (!empty($memberIds)) {
            $users = User::whereIn('id', $memberIds)
                ->select('id', 'name', 'email', 'avatar')
                ->get();
            
            // Group tasks by user
            $tasksByUser = [];
            foreach ($tasks as $task) {
                foreach ($task->assignees as $assignee) {
                    if (!isset($tasksByUser[$assignee->id])) {
                        $tasksByUser[$assignee->id] = [];
                    }
                    $tasksByUser[$assignee->id][] = $task;
                }
            }
            
            // Build members data
            foreach ($users as $user) {
                $userTasks = $tasksByUser[$user->id] ?? [];
                
                $total = count($userTasks);
                $done = 0;
                $activeTasks = collect();
                
                foreach ($userTasks as $task) {
                    if (optional($task->status)->is_completed) {
                        $done++;
                    } else {
                        $activeTasks->push($task);
                    }
                }
                
                $active = $total - $done;
                $previewTasks = $activeTasks->take(5)->values();
                
                // Get user role
                $role = DB::table('project_members')
                    ->where('user_id', $user->id);
                
                if ($selectedProjectId) {
                    $role->where('project_id', $selectedProjectId);
                }
                
                $roleValue = $role->value('role');
                $roleName = ucfirst($roleValue ?? 'Member');
                
                // Calculate capacity
                $maxTasks = 10;
                $capacity = $active > 0 ? min(round(($active / $maxTasks) * 100), 100) : 0;
                
                $members->push([
                    'user' => $user,
                    'role' => $roleName,
                    'total' => $total,
                    'done' => $done,
                    'active' => $active,
                    'capacity' => $capacity,
                    'activeTasks' => $previewTasks,
                ]);
            }
            
            $members = $members->sortByDesc('active')->values();
        }
        
        return view('workload.index', compact(
            'members', 
            'projects', 
            'selectedProjectId', 
            'selectedProject', 
            'projectStats'
        ));
    }
}