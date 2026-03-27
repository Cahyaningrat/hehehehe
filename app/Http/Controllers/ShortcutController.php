<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\TaskShortcut;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ShortcutController extends Controller
{
    /* ── Helper workspace ID ── */
    private function workspaceId(): int
    {
        if (session()->has('workspace_id')) {
            return (int) session('workspace_id');
        }
        $ws = Workspace::where('owner_id', Auth::id())->first()
            ?? Auth::user()->workspaces()->first();

        return $ws ? $ws->id : 0;
    }

    /* ── GET: ambil semua project yang bisa dijadikan shortcut ── */
    public function projects()
    {
        try {
            $wsId = $this->workspaceId();
            $userId = Auth::id();

            Log::info('ShortcutController::projects called', [
                'workspace_id' => $wsId,
                'user_id' => $userId
            ]);

            // Cek apakah workspace ID valid
            if ($wsId === 0) {
                Log::warning('No workspace found for user', ['user_id' => $userId]);
                return response()->json([]);
            }

            // Ambil project milik sendiri + project sebagai member
            $projects = Project::where('workspace_id', $wsId)
                ->where(function ($q) use ($userId) {
                    $q->where('user_id', $userId)
                      ->orWhereHas('members', function($m) use ($userId) {
                          $m->where('user_id', $userId);
                      });
                })
                ->select('id', 'name', 'color', 'description')
                ->orderBy('name')
                ->get();

            Log::info('Projects found', ['count' => $projects->count()]);

            // Tandai project yang sudah ada shortcut-nya
            $existingIds = TaskShortcut::where('user_id', $userId)
                ->pluck('project_id')
                ->toArray();

            $projects = $projects->map(function ($p) use ($existingIds) {
                $p->has_shortcut = in_array($p->id, $existingIds);
                return $p;
            });

            return response()->json($projects);
            
        } catch (\Exception $e) {
            Log::error('Error in ShortcutController::projects', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /* ── POST: tambah shortcut ── */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'project_id' => 'required|exists:projects,id',
            ]);

            $shortcut = TaskShortcut::firstOrCreate([
                'user_id'    => Auth::id(),
                'project_id' => $request->project_id,
            ], [
                'order' => TaskShortcut::where('user_id', Auth::id())->max('order') + 1,
            ]);

            $shortcut->load('project');

            return response()->json([
                'success'  => true,
                'shortcut' => [
                    'id'           => $shortcut->id,
                    'project_id'   => $shortcut->project_id,
                    'project_name' => $shortcut->project->name,
                    'color'        => $shortcut->project->color ?? 'blue',
                ],
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in ShortcutController::store', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /* ── DELETE: hapus shortcut ── */
    public function destroy($projectId)
    {
        try {
            TaskShortcut::where('user_id', Auth::id())
                ->where('project_id', $projectId)
                ->delete();

            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            Log::error('Error in ShortcutController::destroy', [
                'error' => $e->getMessage(),
                'project_id' => $projectId
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}