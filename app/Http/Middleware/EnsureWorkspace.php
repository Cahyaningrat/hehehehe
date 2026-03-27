<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EnsureWorkspace
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $defaultWorkspaceId = 1;
            
            // Pastikan user memiliki workspace default
            if (!DB::table('workspace_user')->where('user_id', $user->id)->where('workspace_id', $defaultWorkspaceId)->exists()) {
                DB::table('workspace_user')->insert([
                    'user_id' => $user->id,
                    'workspace_id' => $defaultWorkspaceId,
                    'role_id' => 3,
                    'status' => 'active',
                    'joined_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            
            // Set session workspace_id jika belum ada
            if (!session()->has('workspace_id')) {
                session(['workspace_id' => $defaultWorkspaceId]);
            }
            
            // ========== TAMBAHKAN INI ==========
            // Jika ada parameter project_id di URL, simpan ke session
            if (request()->has('project_id') && request()->project_id) {
                session(['selected_project_id' => request()->project_id]);
            }
            
            // Jika ada parameter clear_project, hapus dari session
            if (request()->has('clear_project')) {
                session()->forget('selected_project_id');
            }
        }
        
        return $next($request);
    }
}