@extends('layouts.app')
@section('title', 'Team Projects')

@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
.proj-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 16px;
}
.proj-tabs-bar {
    padding: 0 28px;
    border-bottom: 1.5px solid #e5e7eb;
    margin-bottom: 0;
}
.proj-tabs { display: flex; gap: 0; margin-bottom: -1.5px; }
.proj-tab {
    padding: 10px 16px 12px;
    font-size: 13.5px; font-weight: 500; color: #94a3b8;
    text-decoration: none; border-bottom: 2px solid transparent;
    transition: color .12s; white-space: nowrap;
}
.proj-tab:hover { color: #374151; }
.proj-tab.active { color: #0f172a; font-weight: 600; border-bottom-color: #0f172a; }

.empty-team-box {
    text-align: center;
    padding: 60px 40px;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
}
.empty-team-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 16px;
    background: #f3f4f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
}
.empty-team-icon svg {
    width: 32px;
    height: 32px;
}
.empty-team-title {
    font-size: 16px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
}
.empty-team-text {
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 20px;
}
.empty-team-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 20px;
    background: #6366f1;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.15s;
    border: none;
    cursor: pointer;
}
.empty-team-btn:hover {
    background: #4f46e5;
}
</style>
@endpush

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
                <input type="text" id="search-projects" placeholder="Search projects..."
                       oninput="filterProjCards(this.value)">
            </div>
            <button type="button" class="btn-new" onclick="openNewProj()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                New Project
            </button>
        </div>
    </div>

    {{-- Tabs: My Projects & Team Projects --}}
    <div class="proj-tabs-bar">
        <div class="proj-tabs">
            <a href="{{ route('projects.index') }}" class="proj-tab">My Projects</a>
            <a href="{{ route('projects.team') }}" class="proj-tab active">Team Projects</a>
        </div>
    </div>

    <div class="pg-body">
        @if(isset($projects) && $projects->isNotEmpty())
            <div class="proj-cards-grid" id="proj-cards-grid">
                @foreach($projects as $project)
                    <x-project.project-card :project="$project" :isTeamView="true" />
                @endforeach
            </div>
        @else
            <div class="empty-team-box">
                <div class="empty-team-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div class="empty-team-title">No Team Projects Yet</div>
                <div class="empty-team-text">
                    You haven't been added to any team projects yet.<br>
                    Wait for your teammates to add you or create your own project.
                </div>
                <button type="button" class="empty-team-btn" onclick="openNewProj()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Create Project
                </button>
            </div>
        @endif
    </div>

    {{-- Modals --}}
    @include('components.project.project-modals')

@endsection

@push('scripts')
<script>
function filterProjCards(val) {
    const q = val.toLowerCase();
    document.querySelectorAll('#proj-cards-grid .proj-card').forEach(card => {
        const name = card.querySelector('.proj-card-name')?.textContent.toLowerCase() ?? '';
        const desc = card.querySelector('.proj-card-desc')?.textContent.toLowerCase() ?? '';
        const owner = card.querySelector('.proj-card-owner span')?.textContent.toLowerCase() ?? '';
        card.style.display = (name.includes(q) || desc.includes(q) || owner.includes(q)) ? '' : 'none';
    });
}

// Double click handler untuk redirect ke tasks
document.addEventListener('dblclick', function(e) {
    const card = e.target.closest('.proj-card');
    if (!card) return;
    if (e.target.closest('.proj-kebab-wrap')) return;
    const href = card.getAttribute('data-href');
    if (href && href !== '#') {
        window.location.href = href;
    }
});

// Handler untuk form delete (fallback)
document.addEventListener('submit', function(e) {
    const form = e.target.closest('.del-form');
    if (!form) return;
    const name = form.closest('.proj-card')?.querySelector('.proj-card-name')?.textContent.trim() ?? 'project ini';
    if (!confirm(`Hapus project "${name}"?`)) e.preventDefault();
});
</script>
@endpush