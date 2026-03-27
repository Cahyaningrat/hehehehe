<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Workspace;
use App\Models\Project;
use App\Models\User;
use App\Services\TaskService;
use App\Services\FocusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct(
        private TaskService $taskService,
        private FocusService $focusService
    ) {}

    /* ─────────────────────────────────────────
       API METHODS
    ───────────────────────────────────────── */

    public function index(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $filters = $request->only([
            'status_id', 'priority_id', 'assigned_to', 'task_type',
            'tags', 'due_date_from', 'due_date_to', 'search',
            'sort_by', 'sort_direction', 'per_page'
        ]);

        $tasks = $this->taskService->getUserTasks(
            $workspace,
            $request->user(),
            $filters
        );

        return response()->json([
            'success' => true,
            'data' => $tasks
        ]);
    }

    public function store(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('create', [Task::class, $workspace])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status_id' => 'nullable|exists:task_statuses,id',
            'priority_id' => 'nullable|exists:task_priorities,id',
            'parent_id' => 'nullable|exists:tasks,id',
            'estimated_hours' => 'nullable|integer|min:1',
            'story_points' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'task_type' => 'in:task,bug,feature,improvement,epic',
            'privacy' => 'in:public,private,team',
            'assignees' => 'array',
            'assignees.*' => 'exists:users,id',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $task = $this->taskService->createTask(
            $workspace,
            $validator->validated(),
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => $task
        ], 201);
    }

    public function show(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('view', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $task = $this->taskService->getTaskDetails($task);

        return response()->json([
            'success' => true,
            'data' => $task
        ]);
    }

    public function update(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('update', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'status_id' => 'nullable|exists:task_statuses,id',
            'priority_id' => 'nullable|exists:task_priorities,id',
            'estimated_hours' => 'nullable|integer|min:1',
            'story_points' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'end_date' => 'nullable|date|after_or_equal:due_date',
            'assignees' => 'array',
            'assignees.*' => 'exists:users,id',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
            'progress' => 'nullable|integer|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $task = $this->taskService->updateTask(
            $task,
            $validator->validated(),
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'data' => $task
        ]);
    }

    public function destroy(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('delete', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $this->taskService->deleteTask($task, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ]);
    }

    public function changeStatus(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('update', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status_id' => 'required|exists:task_statuses,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $task = $this->taskService->changeStatus(
            $task,
            $request->status_id,
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'data' => $task
        ]);
    }

    public function updateProgress(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('update', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'progress' => 'required|integer|min:0|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $task = $this->taskService->updateProgress(
            $task,
            $request->progress,
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Progress updated successfully',
            'data' => $task
        ]);
    }

    public function assign(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('update', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $assignments = $this->taskService->assignUsers(
            $task,
            $request->user_ids,
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Users assigned successfully',
            'data' => $assignments
        ]);
    }

    public function unassign(Request $request, Task $task, int $userId): JsonResponse
    {
        if (!$request->user()->can('update', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $task->assignees()->detach($userId);

        return response()->json([
            'success' => true,
            'message' => 'User unassigned successfully'
        ]);
    }

    public function addTags(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('update', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'tag_ids' => 'required|array',
            'tag_ids.*' => 'exists:tags,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $task->tags()->attach($request->tag_ids);

        return response()->json([
            'success' => true,
            'message' => 'Tags added successfully',
            'data' => $task->tags
        ]);
    }

    public function removeTags(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('update', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'tag_ids' => 'required|array',
            'tag_ids.*' => 'exists:tags,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $task->tags()->detach($request->tag_ids);

        return response()->json([
            'success' => true,
            'message' => 'Tags removed successfully'
        ]);
    }

    public function duplicate(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('create', [Task::class, $task->workspace])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $newTask = $this->taskService->duplicateTask($task, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Task duplicated successfully',
            'data' => $newTask
        ]);
    }

    public function statistics(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $stats = $this->taskService->getTaskStats(
            $workspace,
            $request->user()
        );

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    public function timeline(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('view', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $logs = $task->logs()->with('user')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    /* ─────────────────────────────────────────
       WEB METHODS (for inline editing)
    ───────────────────────────────────────── */

    /**
     * Update task via web request (for inline editing)
     */
    public function updateWeb(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        
        // Check authorization
        if (!Auth::user()->can('update', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status_id' => 'nullable|exists:task_statuses,id',
            'priority_id' => 'nullable|exists:task_priorities,id',
            'assignee_id' => 'nullable|exists:users,id',
            'project_id' => 'nullable|exists:projects,id',
            'due_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'start_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();
        $updated = false;

        // Update fields
        if ($request->has('title')) {
            $task->title = $validated['title'];
            $updated = true;
        }

        if ($request->has('description')) {
            $task->description = $validated['description'];
            $updated = true;
        }

        if ($request->has('priority_id')) {
            $task->priority_id = $validated['priority_id'];
            $updated = true;
        }

        if ($request->has('status_id')) {
            $task->status_id = $validated['status_id'];
            
            // Handle completed status
            $status = \App\Models\TaskStatus::find($validated['status_id']);
            if ($status && strtolower($status->name) === 'done') {
                if (is_null($task->completed_at)) {
                    $task->completed_at = now();
                }
            } elseif ($task->completed_at && (!$status || strtolower($status->name) !== 'done')) {
                $task->completed_at = null;
            }
            $updated = true;
        }

        if ($request->has('due_date')) {
            $task->due_date = $validated['due_date'] ? \Carbon\Carbon::parse($validated['due_date']) : null;
            $updated = true;
        }

        if ($request->has('end_date')) {
            $task->end_date = $validated['end_date'] ? \Carbon\Carbon::parse($validated['end_date']) : null;
            $updated = true;
        }

        if ($request->has('start_date')) {
            $task->start_date = $validated['start_date'] ? \Carbon\Carbon::parse($validated['start_date']) : null;
            $updated = true;
        }

        if ($updated) {
            $task->save();
        }

        // Update assignee
        if ($request->has('assignee_id')) {
            if ($request->assignee_id) {
                $task->assignees()->sync([$request->assignee_id]);
            } else {
                $task->assignees()->detach();
            }
        }

        // Update project
        if ($request->has('project_id')) {
            $task->project_id = $validated['project_id'] ?: null;
            $task->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'task' => $task->fresh(['priority', 'status', 'assignees', 'project'])
        ]);
    }

    /**
     * Toggle task complete status
     */
    public function toggleCompleteWeb(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        
        if (!Auth::user()->can('update', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $completed = $request->input('completed', false);
        
        if ($completed) {
            $task->completed_at = now();
            $message = 'Task marked as completed';
        } else {
            $task->completed_at = null;
            $message = 'Task reopened';
        }
        
        $task->save();
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'completed' => (bool) $completed
        ]);
    }

    /**
     * Delete task via web request
     */
    public function destroyWeb(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        
        if (!Auth::user()->can('delete', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ]);
    }

    /**
     * Get task data for editing
     */
    public function editWeb($id)
    {
        $task = Task::with(['priority', 'status', 'assignees', 'project'])->findOrFail($id);
        
        if (!Auth::user()->can('view', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'task' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'priority_id' => $task->priority_id,
                'status_id' => $task->status_id,
                'assignee_id' => $task->assignees->first()?->id,
                'project_id' => $task->project_id,
                'due_date' => $task->due_date instanceof \Carbon\Carbon ? $task->due_date->format('Y-m-d') : $task->due_date,
                'end_date' => $task->end_date instanceof \Carbon\Carbon ? $task->end_date->format('Y-m-d') : $task->end_date,
                'start_date' => $task->start_date instanceof \Carbon\Carbon ? $task->start_date->format('Y-m-d') : $task->start_date,
            ]
        ]);
    }

    /* ─────────────────────────────────────────
       PROJECT MEMBERS MANAGEMENT
    ───────────────────────────────────────── */

    /**
     * Check if user has access to project
     */
    private function hasProjectAccess($project): bool
    {
        $isOwner = Auth::id() === $project->owner_id;
        $isMember = $project->members()->where('user_id', Auth::id())->exists();
        
        return $isOwner || $isMember;
    }

    /**
     * Check if user can manage project members (add/remove/update role)
     */
    private function canManageMembers($project): bool
    {
        // Owner can always manage
        if (Auth::id() === $project->owner_id) {
            return true;
        }
        
        // Check if user is admin member
        $member = $project->members()->where('user_id', Auth::id())->first();
        return $member && $member->pivot->role === 'admin';
    }

    /**
     * Display members page for a project (Web View)
     */
    public function members(Request $request)
    {
        $projectId = $request->get('project_id');
        
        if (!$projectId) {
            return redirect()->route('tasks.overview')
                ->with('warning', 'Please select a project first to view members.');
        }
        
        $project = Project::with(['members', 'owner'])->find($projectId);
        
        if (!$project) {
            return redirect()->route('tasks.overview')
                ->with('error', 'Project not found.');
        }
        
        // Check if user has access to this project
        if (!$this->hasProjectAccess($project)) {
            return redirect()->route('tasks.overview')
                ->with('error', 'You do not have permission to view this project.');
        }
        
        // Save project_id to session
        session(['selected_project_id' => $project->id]);
        
        $members = $project->members;
        
        return view('tasks.members', compact('project', 'members'));
    }

    /**
     * Get project members (API) - TANPA PERMISSION CHECK
     */
    public function getProjectMembers($projectId): JsonResponse
    {
        try {
            $project = Project::with(['members' => function($query) {
                $query->withPivot('role');
            }, 'owner'])->find($projectId);
            
            if (!$project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found'
                ], 404);
            }
            
            // HAPUS PERMISSION CHECK - LANGSUNG AMBIL MEMBERS
            // if (!$this->hasProjectAccess($project)) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'You do not have permission to view members of this project'
            //     ], 403);
            // }
            
            $members = $project->members->map(function($member) use ($project) {
                return [
                    'id' => $member->id,
                    'name' => $member->name,
                    'email' => $member->email,
                    'avatar' => $member->avatar,
                    'role' => $member->pivot->role ?? 'member',
                    'is_owner' => $project->owner_id == $member->id,
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => [
                    'members' => $members,
                    'total' => $members->count()
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error getting project members: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load members: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search users to add to project (API)
     */
    public function searchUsers(Request $request): JsonResponse
    {
        try {
            $search = $request->get('q');
            $projectId = $request->get('project_id');
            
            if (!$projectId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project ID is required'
                ], 400);
            }
            
            $project = Project::find($projectId);
            
            if (!$project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found'
                ], 404);
            }
            
            // HAPUS PERMISSION CHECK SEMENTARA
            // if (!$this->canManageMembers($project)) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'You do not have permission to add members to this project'
            //     ], 403);
            // }
            
            $existingMemberIds = $project->members()->pluck('users.id')->toArray();
            
            $users = User::where(function($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                          ->orWhere('email', 'LIKE', "%{$search}%");
                })
                ->whereNotIn('id', $existingMemberIds)
                ->where('id', '!=', Auth::id())
                ->limit(10)
                ->get(['id', 'name', 'email', 'avatar']);
            
            return response()->json($users);
            
        } catch (\Exception $e) {
            \Log::error('Error searching users: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to search users: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add member to project (API) - TANPA PERMISSION CHECK
     */
    public function addMember(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'required|exists:users,id',
            'role' => 'nullable|in:admin,member,viewer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $project = Project::findOrFail($request->project_id);
        
        // HAPUS PERMISSION CHECK - LANGSUNG TAMBAH MEMBER
        // if (!$this->canManageMembers($project)) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'You do not have permission to add members to this project'
        //     ], 403);
        // }
        
        // Check if member already exists
        if ($project->members()->where('user_id', $request->user_id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'User is already a member of this project'
            ], 400);
        }
        
        // Tambahkan member
        $project->members()->attach($request->user_id, [
            'role' => $request->role ?? 'member',
            'joined_at' => now()
        ]);
        
        $user = User::find($request->user_id);
        
        return response()->json([
            'success' => true,
            'message' => 'Member added successfully',
            'member' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'role' => $request->role ?? 'member'
            ]
        ]);
    }

    /**
     * Remove member from project (API)
     */
    public function removeMember(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $project = Project::findOrFail($request->project_id);
        
        // HAPUS PERMISSION CHECK SEMENTARA
        // if (!$this->canManageMembers($project)) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'You do not have permission to remove members from this project'
        //     ], 403);
        // }
        
        // Prevent removing the project owner
        if ($project->owner_id == $request->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot remove the project owner'
            ], 400);
        }
        
        // Prevent removing self
        if (Auth::id() == $request->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot remove yourself from the project'
            ], 400);
        }
        
        $project->members()->detach($request->user_id);
        
        return response()->json([
            'success' => true,
            'message' => 'Member removed successfully'
        ]);
    }

    /**
     * Update member role (API)
     */
    public function updateMemberRole(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:admin,member,viewer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $project = Project::findOrFail($request->project_id);
        
        // HAPUS PERMISSION CHECK SEMENTARA
        // if (!$this->canManageMembers($project)) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'You do not have permission to update member roles'
        //     ], 403);
        // }
        
        // Prevent changing owner's role
        if ($project->owner_id == $request->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot change the role of project owner'
            ], 400);
        }
        
        $project->members()->updateExistingPivot($request->user_id, [
            'role' => $request->role
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Role updated successfully'
        ]);
    }

    /**
     * Check if user exists by email
     */
    public function checkUser(Request $request): JsonResponse
    {
        try {
            $email = $request->get('email');
            
            if (!$email) {
                return response()->json([
                    'exists' => false,
                    'message' => 'Email is required'
                ]);
            }
            
            $user = User::where('email', $email)->first();
            
            if ($user) {
                return response()->json([
                    'exists' => true,
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email
                ]);
            }
            
            return response()->json([
                'exists' => false,
                'message' => 'User with email "' . $email . '" not found'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'exists' => false,
                'message' => 'Error checking user: ' . $e->getMessage()
            ], 500);
        }
    }
}