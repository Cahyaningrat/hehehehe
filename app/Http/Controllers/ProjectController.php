<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Workspace;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    const COLORS = ['blue', 'teal', 'yellow', 'purple', 'pink', 'green'];

    /* ── Workspace ID ── */
    private function currentWorkspaceId(): int
    {
        if (session()->has('workspace_id')) {
            return (int) session('workspace_id');
        }

        // Cek workspace personal user
        $workspace = Workspace::where('owner_id', Auth::id())
            ->where('settings->personal', true)
            ->first();

        if (! $workspace) {
            $workspace = Auth::user()->workspaces()->first();
        }

        if (! $workspace) {
            $workspace = $this->createDefaultWorkspace(Auth::user());
        }

        session(['workspace_id' => $workspace->id]);

        return $workspace->id;
    }

    // Alias untuk compatibility
    private function workspaceId(): int
    {
        return $this->currentWorkspaceId();
    }

    private function createDefaultWorkspace($user): Workspace
    {
        $workspace = Workspace::create([
            'name'     => "{$user->name}'s Workspace",
            'slug'     => Str::slug($user->name) . '-' . Str::random(6),
            'owner_id' => $user->id,
            'plan'     => 'free',
            'settings' => ['personal' => true, 'default_view' => 'board'],
        ]);

        $role = \App\Models\Role::firstOrCreate(
            ['name' => 'Workspace Admin', 'scope' => 'workspace'],
            ['description' => 'Workspace administrator', 'permissions' => ['*'], 'hierarchy_level' => 90]
        );

        $workspace->users()->attach($user->id, [
            'role_id'   => $role->id,
            'status'    => 'active',
            'joined_at' => now(),
        ]);

        return $workspace;
    }

    /* ── Load & transform untuk card ── */
    private function loadForCards($query)
    {
        return $query
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => fn($q) => $q->whereHas(
                    'status', fn($sq) => $sq->where('name', 'Done')
                ),
            ])
            ->with([
                'members' => fn($q) => $q->select('users.id', 'users.name')->limit(4),
                'owner:id,name',
            ])
            ->latest()
            ->get()
            ->map(fn($p) => $this->appendCardData($p));
    }

    private function appendCardData(Project $p): Project
    {
        $total     = $p->tasks_count           ?? 0;
        $completed = $p->completed_tasks_count ?? 0;

        $p->progress      = $total > 0 ? (int) round(($completed / $total) * 100) : 0;
        $p->tasks_summary = "{$completed}/{$total}";

        $p->formatted_due = $p->due_date
            ? \Carbon\Carbon::parse($p->due_date)->format('M j')
            : '';

        $palette = ['blue', 'purple', 'pink', 'green', 'amber', 'indigo'];

        if ($p->relationLoaded('members')) {
            $p->members_data = $p->members->map(function ($user, $i) use ($palette) {
                $parts = explode(' ', trim($user->name));
                return [
                    'initials' => strtoupper(($parts[0][0] ?? '') . ($parts[1][0] ?? '')),
                    'name'     => $user->name,
                    'color'    => $palette[$i % count($palette)],
                ];
            })->values()->toArray();
        } else {
            $p->members_data = [];
        }

        return $p;
    }

    /* ── My Projects ── */
    public function index(Request $request)
    {
        $wsId = $this->currentWorkspaceId();

        // ✅ TAMBAHKAN: hanya project personal (type = 'personal')
        $query = Project::where('workspace_id', $wsId)
            ->where('user_id', Auth::id())
            ->where('type', 'personal'); // <-- TAMBAHKAN INI

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($sq) =>
                $sq->where('name', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $projects = $this->loadForCards($query);

        return view('projects.my-projects', compact('projects'));
    }

    /* ── Team Projects ── */
    public function team(Request $request)
    {
        $teamWorkspaceId = 1;
        $user = Auth::user();
        
        // ✅ TAMBAHKAN: hanya project team (type = 'team')
        $query = Project::where('workspace_id', $teamWorkspaceId)
            ->where('type', 'team') // <-- TAMBAHKAN INI
            ->whereHas('members', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($sq) use ($q) {
                $sq->where('name', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%");
            });
        }
        
        $projects = $this->loadForCards($query);
        
        return view('projects.team-projects', compact('projects'));
    }

    /* ── Templates ── */
    public function templates()
    {
        return view('projects.templates');
    }

    /* ── Show ── */
    public function show(Project $project)
    {
        $this->gate($project);

        $project->load([
            'tasks'   => fn($q) => $q->orderBy('order')->limit(50),
            'members' => fn($q) => $q->select('users.id', 'users.name', 'users.email'),
            'owner',
        ]);

        $project->tasks_count           = $project->tasks->count();
        $project->completed_tasks_count = $project->tasks->filter(
            fn($t) => optional($t->status)->name === 'Done'
        )->count();

        $this->appendCardData($project);

        return view('projects.show', compact('project'));
    }

    /* ── Create ── */
    public function create()
    {
        $colors = self::COLORS;
        return view('projects.create', compact('colors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'color'       => 'nullable|in:' . implode(',', self::COLORS),
            'type'        => 'nullable|in:personal,team',
            'status'      => 'nullable|in:active,on_hold,completed,archived',
            'start_date'  => 'nullable|date',
            'due_date'    => 'nullable|date|after_or_equal:start_date',
        ]);

        // Tentukan workspace berdasarkan type project
        $workspaceId = $validated['type'] === 'team' ? 1 : $this->currentWorkspaceId();
        
        $project = Project::create([
            'workspace_id' => $workspaceId,
            'user_id'      => Auth::id(),
            'name'         => $validated['name'],
            'description'  => $validated['description'] ?? null,
            'color'        => $validated['color']        ?? 'blue',
            'type'         => $validated['type']         ?? 'personal',
            'status'       => $validated['status']       ?? 'active',
            'start_date'   => $validated['start_date']   ?? null,
            'due_date'     => $validated['due_date']      ?? null,
        ]);

        // Add owner as member
        $project->members()->attach(Auth::id(), [
            'role' => 'owner',
            'joined_at' => now(),
        ]);
        
        // Jika project type = team, tambahkan semua user di workspace tim sebagai member
        if ($validated['type'] === 'team') {
            $teamWorkspaceId = 1;
            $allUsers = User::whereHas('workspaces', function($q) use ($teamWorkspaceId) {
                $q->where('workspace_id', $teamWorkspaceId);
            })->get();
            
            foreach ($allUsers as $user) {
                if ($user->id !== Auth::id()) {
                    if (!$project->members()->where('user_id', $user->id)->exists()) {
                        $project->members()->attach($user->id, [
                            'role' => 'member',
                            'joined_at' => now(),
                        ]);
                    }
                }
            }
        }

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', "Project \"{$project->name}\" berhasil dibuat!");
    }

    /* ── Edit & Update ── */
    public function edit(Project $project)
    {
        $this->gate($project);
        $colors = self::COLORS;
        return view('projects.edit', compact('project', 'colors'));
    }

    public function update(Request $request, Project $project)
    {
        $this->gate($project);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'color'       => 'nullable|in:' . implode(',', self::COLORS),
            'type'        => 'nullable|in:personal,team',
            'status'      => 'nullable|in:active,on_hold,completed,archived',
            'start_date'  => 'nullable|date',
            'due_date'    => 'nullable|date|after_or_equal:start_date',
        ]);

        if (($validated['status'] ?? null) === 'completed' && $project->status !== 'completed') {
            $validated['completed_at'] = now();
        }

        $project->update($validated);

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', "Project \"{$project->name}\" berhasil diperbarui!");
    }

    /* ── Delete ── */
    public function destroy(Project $project)
    {
        $this->gate($project);
        $name = $project->name;
        
        // Detach all members first
        $project->members()->detach();
        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', "Project \"{$name}\" berhasil dihapus.");
    }

    /* ── Gate ── */
    private function gate(Project $project): void
    {
        $allowed = $project->user_id === Auth::id()
                || $project->members()->where('user_id', Auth::id())->exists();

        if (! $allowed) {
            abort(403, 'Anda tidak memiliki akses ke project ini.');
        }
    }

    /* ═══════════════════════════════════════════════════════════
       AJAX METHODS FOR MODAL
    ═══════════════════════════════════════════════════════════ */

    public function getProjectJson(Project $project)
    {
        $this->gate($project);
        
        return response()->json([
            'id' => $project->id,
            'name' => $project->name,
            'description' => $project->description,
            'color' => $project->color ?? 'blue',
            'type' => $project->type,
            'status' => $project->status,
            'start_date' => $project->start_date ? $project->start_date->format('Y-m-d') : null,
            'due_date' => $project->due_date ? $project->due_date->format('Y-m-d') : null,
        ]);
    }

    public function storeAjax(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|in:' . implode(',', self::COLORS),
            'type' => 'nullable|in:personal,team',
            'status' => 'nullable|in:active,on_hold,completed,archived',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Tentukan workspace berdasarkan type project
        $workspaceId = $validated['type'] === 'team' ? 1 : $this->currentWorkspaceId();
        
        $project = Project::create([
            'workspace_id' => $workspaceId,
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'color' => $validated['color'] ?? 'blue',
            'type' => $validated['type'] ?? 'personal',
            'status' => $validated['status'] ?? 'active',
            'start_date' => $validated['start_date'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
        ]);

        // Add owner as member - menggunakan syncWithoutDetaching
        $project->members()->syncWithoutDetaching([
            Auth::id() => [
                'role' => 'owner',
                'joined_at' => now(),
            ]
        ]);
        
        // Jika project type = team, tambahkan semua user di workspace tim sebagai member
        if ($validated['type'] === 'team') {
            $teamWorkspaceId = 1;
            $allUsers = User::whereHas('workspaces', function($q) use ($teamWorkspaceId) {
                $q->where('workspace_id', $teamWorkspaceId);
            })->get();
            
            $memberData = [];
            foreach ($allUsers as $user) {
                if ($user->id !== Auth::id()) {
                    $memberData[$user->id] = [
                        'role' => 'member',
                        'joined_at' => now(),
                    ];
                }
            }
            
            if (!empty($memberData)) {
                $project->members()->syncWithoutDetaching($memberData);
            }
        }

        // Process invites if any
        if ($request->has('invites') && is_array($request->invites)) {
            $inviteData = [];
            foreach ($request->invites as $invite) {
                if (!empty($invite['email'])) {
                    $user = \App\Models\User::where('email', $invite['email'])->first();
                    if ($user && $user->id !== Auth::id()) {
                        $inviteData[$user->id] = [
                            'role' => $invite['role'] ?? 'member',
                            'joined_at' => now(),
                        ];
                    }
                }
            }
            
            if (!empty($inviteData)) {
                $project->members()->syncWithoutDetaching($inviteData);
            }
        }

        // Load fresh data for card
        $project = Project::withCount(['tasks'])->with(['owner:id,name'])->find($project->id);
        $project = $this->appendCardData($project);

        return response()->json([
            'success' => true,
            'project' => $project,
            'message' => "Project \"{$project->name}\" berhasil dibuat!"
        ]);
    }

    public function updateAjax(Request $request, Project $project)
    {
        $this->gate($project);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|in:' . implode(',', self::COLORS),
            'status' => 'nullable|in:active,on_hold,completed,archived',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if (($validated['status'] ?? null) === 'completed' && $project->status !== 'completed') {
            $validated['completed_at'] = now();
        }

        $project->update($validated);

        $project = Project::withCount(['tasks'])->with(['owner:id,name'])->find($project->id);
        $project = $this->appendCardData($project);

        return response()->json([
            'success' => true,
            'project' => $project,
            'message' => "Project \"{$project->name}\" berhasil diperbarui!"
        ]);
    }

    public function destroyAjax(Project $project)
    {
        $this->gate($project);
        $name = $project->name;
        
        // Detach all members first
        $project->members()->detach();
        $project->delete();

        return response()->json([
            'success' => true,
            'message' => "Project \"{$name}\" berhasil dihapus."
        ]);
    }
}