@extends('layouts.app')
@section('title', 'My Projects')

@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
.proj-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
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
                <input type="text" placeholder="Search projects..."
                       oninput="filterProjCards(this.value)">
            </div>
            {{-- Tombol New Project → buka modal --}}
            <button type="button" class="btn-new" onclick="openNewProj()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                New Project
            </button>
        </div>
    </div>

    {{-- Tabs: tanpa Templates --}}
    <div class="proj-tabs-bar">
        <div class="proj-tabs">
            <a href="{{ route('projects.index') }}" class="proj-tab active">My Projects</a>
            <a href="{{ route('projects.team') }}"  class="proj-tab">Team Projects</a>
        </div>
    </div>

    <div class="pg-body">
        @if(isset($projects) && $projects->isNotEmpty())
            <div class="proj-cards-grid" id="proj-cards-grid">
                @foreach($projects as $project)
                    <x-project.project-card :project="$project" />
                @endforeach
            </div>
        @else
            <div class="empty-box">
                <p>Belum ada project. Mulai dengan membuat project baru!</p>
                <button type="button" class="btn-new" onclick="openNewProj()" style="margin-top:12px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    New Project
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
        card.style.display = (name.includes(q) || desc.includes(q)) ? '' : 'none';
    });
}

// Double click handler untuk redirect ke tasks
document.addEventListener('dblclick', function(e) {
    const card = e.target.closest('.proj-card');
    if (!card) return;
    // Jangan redirect jika klik pada kebab menu atau tombol di dalam dropdown
    if (e.target.closest('.proj-kebab-wrap')) return;
    const href = card.getAttribute('data-href');
    if (href && href !== '#') {
        window.location.href = href;
    }
});

// Catatan: Handler untuk form delete sudah tidak diperlukan karena delete menggunakan AJAX
// Tapi kita tetap simpan untuk fallback jika ada form delete yang tersisa
document.addEventListener('submit', function(e) {
    const form = e.target.closest('.del-form');
    if (!form) return;
    const name = form.closest('.proj-card')?.querySelector('.proj-card-name')?.textContent.trim() ?? 'project ini';
    if (!confirm(`Hapus project "${name}"?`)) e.preventDefault();
});
</script>
@endpush