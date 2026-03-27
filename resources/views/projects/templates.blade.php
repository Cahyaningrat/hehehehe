@extends('layouts.app')

@section('title', 'Templates')

@section('content')

    <div class="pg-header">
        <div>
            <h1 class="pg-title">Projects</h1>
            <p class="pg-subtitle">Manage all projects in your workspace</p>
        </div>
        <div class="toolbar">
            <div class="search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" placeholder="Search projects...">
            </div>
            <a href="{{ route('projects.create') }}" class="btn-new">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                New Project
            </a>
        </div>
    </div>

    <x-project.project-tabs active="templates" />

    <div class="pg-body">
        <div class="empty-box">
            <p>Save project structures as templates and reuse them.</p>
            <button type="button" class="btn-outline">Create Template</button>
        </div>
    </div>

@endsection