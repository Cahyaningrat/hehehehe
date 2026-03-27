<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ProjectFilterMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Jika ada parameter project_id di URL
        if ($request->has('project_id')) {
            Session::put('selected_project_id', $request->project_id);
        }
        
        // Jika ada parameter clear_project
        if ($request->has('clear_project')) {
            Session::forget('selected_project_id');
        }
        
        return $next($request);
    }
}