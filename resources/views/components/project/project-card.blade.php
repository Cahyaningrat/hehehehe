@props([
    'project'  => null,
    'name'     => 'Project',
    'desc'     => '',
    'progress' => 0,
    'color'    => 'blue',
    'tasks'    => '0/0',
    'due'      => '',
    'members'  => [],
    'isTeamView' => false,
])

@php
    if ($project) {
        $name     = $project->name;
        $desc     = $project->description   ?? '';
        $progress = $project->progress      ?? 0;
        $color    = $project->color         ?? 'blue';
        $tasks    = $project->tasks_summary ?? '0/0';
        $due      = $project->formatted_due ?? '';
        $members  = $project->members_data  ?? [];
    }

    $initial  = strtoupper(mb_substr($name, 0, 1));
    $cardHref = $project ? route('tasks.overview') . '?project_id=' . $project->id : route('tasks.overview');
    $delUrl   = $project ? route('projects.destroy', $project->id) : '';

    $barColors = [
        'blue'   => '#3b82f6',
        'teal'   => '#2DD4BF',
        'yellow' => '#f59e0b',
        'purple' => '#8b5cf6',
        'pink'   => '#ec4899',
        'green'  => '#10b981',
    ];
    $barColor = $barColors[$color] ?? '#3b82f6';

    $iconStyles = [
        'blue'   => ['bg' => '#EFF6FF', 'text' => '#3b82f6'],
        'teal'   => ['bg' => '#F0FDFA', 'text' => '#2DD4BF'],
        'yellow' => ['bg' => '#FFFBEB', 'text' => '#f59e0b'],
        'purple' => ['bg' => '#F5F3FF', 'text' => '#8b5cf6'],
        'pink'   => ['bg' => '#FDF2F8', 'text' => '#ec4899'],
        'green'  => ['bg' => '#F0FDF4', 'text' => '#10b981'],
    ];
    $iconStyle = $iconStyles[$color] ?? $iconStyles['blue'];

    $avatarColors = ['#3b82f6','#8b5cf6','#ec4899','#10b981','#f59e0b','#6366f1','#2DD4BF'];

    $editName   = $project ? addslashes($project->name) : '';
    $editDesc   = $project ? addslashes($project->description ?? '') : '';
    $editColor  = $project ? ($project->color ?? 'blue') : 'blue';
    $editStatus = $project ? ($project->status ?? 'active') : 'active';
    $editStart  = $project && $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '';
    $editDue    = $project && $project->due_date   ? \Carbon\Carbon::parse($project->due_date)->format('Y-m-d')   : '';
    $editId     = $project ? $project->id : 0;
    
    // Owner name for team view
    $ownerName = $project && $project->owner ? $project->owner->name : '';
@endphp

<div class="proj-card" 
     data-project-id="{{ $project ? $project->id : '' }}"
     data-href="{{ $cardHref }}" 
     style="cursor:pointer;">

    {{-- Top row --}}
    <div class="proj-card-header">
        <div class="proj-card-id">
            <div class="proj-card-icon"
                 style="background:{{ $iconStyle['bg'] }}; color:{{ $iconStyle['text'] }};">
                {{ $initial }}
            </div>
            <div class="proj-card-meta">
                <div class="proj-card-name">{{ $name }}</div>
                @if($desc)
                    <div class="proj-card-desc">{{ Str::limit($desc, 48) }}</div>
                @endif
                @if($isTeamView && $ownerName)
                    <div class="proj-card-owner">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span>{{ $ownerName }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kebab menu --}}
        <div class="proj-kebab-wrap">
            <button class="proj-kebab-btn"
                    onclick="event.stopPropagation(); toggleProjMenu(this)">
                <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor">
                    <circle cx="10" cy="4"  r="1.6"/>
                    <circle cx="10" cy="10" r="1.6"/>
                    <circle cx="10" cy="16" r="1.6"/>
                </svg>
            </button>
            <div class="proj-dropdown">
                {{-- View Tasks --}}
                <a href="{{ $cardHref }}" class="proj-dd-item" onclick="event.stopPropagation()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 11l3 3L22 4"/>
                        <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
                    </svg>
                    Lihat Tasks
                </a>

                @if($project && !$isTeamView)
                {{-- Edit - only for own projects --}}
                <button type="button" class="proj-dd-item"
                        onclick="event.stopPropagation();
                                 openEditProj({{ $editId }},'{{ $editName }}','{{ $editDesc }}','{{ $editColor }}','{{ $editStatus }}','{{ $editStart }}','{{ $editDue }}')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Edit
                </button>

                {{-- Delete with custom modal --}}
                <button type="button" 
                        class="proj-dd-item proj-dd-danger"
                        onclick="event.stopPropagation(); showDeleteModal({{ $project->id }}, '{{ addslashes($project->name) }}', this.closest('.proj-card'), '{{ $delUrl }}')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                    </svg>
                    Hapus
                </button>
                @endif
                
                @if($isTeamView && $project)
                {{-- View Details - for team projects --}}
                <a href="{{ route('projects.show', $project->id) }}" class="proj-dd-item" onclick="event.stopPropagation()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4M12 16h.01"/>
                    </svg>
                    View Details
                </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Progress --}}
    <div class="proj-progress-wrap">
        <div class="proj-progress-row">
            <span class="proj-progress-label">Progress</span>
            <span class="proj-progress-pct">{{ $progress }}%</span>
        </div>
        <div class="proj-prog-track">
            <div class="proj-prog-fill"
                 style="width:{{ $progress }}%; background:{{ $barColor }};"></div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="proj-card-foot">
        <span class="proj-task-count">{{ $tasks }} tasks</span>
        <div class="proj-card-right">
            @if($due)
                <div class="proj-due">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    {{ $due }}
                </div>
            @endif
            @if(count($members) > 0)
                <div class="proj-avatars">
                    @foreach(array_slice($members, 0, 3) as $mi => $m)
                        @php $avc = $avatarColors[$mi % count($avatarColors)]; @endphp
                        <div class="proj-av" style="background:{{ $avc }};" title="{{ $m['name'] ?? '' }}">
                            {{ strtoupper($m['initials'] ?? '?') }}
                        </div>
                    @endforeach
                    @if(count($members) > 3)
                        <div class="proj-av" style="background:#e5e7eb;color:#6b7280;">
                            +{{ count($members) - 3 }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

</div>

{{-- Custom Delete Modal --}}
<div id="deleteModal" class="delete-modal" style="display: none;">
    <div class="delete-modal-overlay"></div>
    <div class="delete-modal-container">
        <div class="delete-modal-content">
            <div class="delete-modal-header">
                <div class="delete-modal-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                        <path d="M10 11v5M14 11v5"/>
                    </svg>
                </div>
                <h3>Hapus Project</h3>
            </div>
            <div class="delete-modal-body">
                <p>Apakah Anda yakin ingin menghapus project <strong id="deleteProjectName"></strong>?</p>
                <p class="delete-modal-warning">Tindakan ini tidak dapat dibatalkan. Semua data project akan hilang secara permanen.</p>
            </div>
            <div class="delete-modal-footer">
                <button type="button" class="delete-modal-btn cancel" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="delete-modal-btn confirm" onclick="confirmDelete()">Hapus</button>
            </div>
        </div>
    </div>
</div>

<style>
.proj-card {
    background: #fff; border: 1px solid #e5e7eb; border-radius: 14px;
    padding: 20px; cursor: pointer; transition: box-shadow .18s, transform .18s;
    display: flex; flex-direction: column; gap: 14px; position: relative;
    width: 300px;
}
.proj-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.07); transform: translateY(-1px); }
.proj-card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
.proj-card-id { display: flex; align-items: flex-start; gap: 12px; min-width: 0; flex: 1; }
.proj-card-icon { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 700; flex-shrink: 0; }
.proj-card-meta { min-width: 0; flex: 1; }
.proj-card-name { font-size: 14.5px; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; letter-spacing: -0.2px; }
.proj-card-desc { font-size: 12.5px; color: #94a3b8; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.proj-card-owner { 
    display: flex; align-items: center; gap: 4px; 
    font-size: 10.5px; color: #9ca3af; margin-top: 4px; 
}
.proj-card-owner svg { width: 10px; height: 10px; }
.proj-card-owner span { 
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis; 
}
.proj-kebab-wrap { position: relative; flex-shrink: 0; }
.proj-kebab-btn { background: none; border: none; cursor: pointer; color: #94a3b8; padding: 4px 6px; border-radius: 6px; line-height: 0; transition: background .12s, color .12s; }
.proj-kebab-btn:hover { background: #f3f4f6; color: #374151; }
.proj-dropdown { position: absolute; right: 0; top: calc(100% + 4px); background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; box-shadow: 0 6px 20px rgba(0,0,0,.1); min-width: 148px; z-index: 200; display: none; overflow: hidden; }
.proj-dropdown.open { display: block; }
.proj-dd-item { display: flex; align-items: center; gap: 8px; padding: 9px 14px; font-size: 13px; color: #374151; text-decoration: none; background: none; border: none; width: 100%; cursor: pointer; font-family: inherit; transition: background .1s; }
.proj-dd-item svg { width: 13px; height: 13px; flex-shrink: 0; }
.proj-dd-item:hover { background: #f9fafb; }
.proj-dd-danger { color: #ef4444; }
.proj-dd-danger:hover { background: #fef2f2; }
.proj-progress-wrap { display: flex; flex-direction: column; gap: 7px; }
.proj-progress-row { display: flex; align-items: center; justify-content: space-between; }
.proj-progress-label { font-size: 12.5px; color: #94a3b8; }
.proj-progress-pct { font-size: 13px; font-weight: 700; color: #0f172a; }
.proj-prog-track { height: 6px; background: #f1f5f9; border-radius: 99px; overflow: hidden; }
.proj-prog-fill { height: 100%; border-radius: 99px; transition: width 0.5s cubic-bezier(0.4,0,0.2,1); }
.proj-card-foot { display: flex; align-items: center; justify-content: space-between; }
.proj-task-count { font-size: 12.5px; color: #64748b; font-weight: 500; }
.proj-card-right { display: flex; align-items: center; gap: 10px; }
.proj-due { display: flex; align-items: center; gap: 4px; font-size: 12px; color: #94a3b8; }
.proj-due svg { width: 12px; height: 12px; }
.proj-avatars { display: flex; align-items: center; }
.proj-av { width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 700; color: #fff; border: 2px solid #fff; margin-left: -5px; }
.proj-av:first-child { margin-left: 0; }

/* Custom Delete Modal Styles */
.delete-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.delete-modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
}

.delete-modal-container {
    position: relative;
    z-index: 10001;
    width: 90%;
    max-width: 420px;
    animation: modalSlideIn 0.2s ease-out;
}

.delete-modal-content {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.2);
}

.delete-modal-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 20px 24px 12px 24px;
    border-bottom: 1px solid #f0f2f5;
}

.delete-modal-icon {
    width: 44px;
    height: 44px;
    background: #fee2e2;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.delete-modal-icon svg {
    width: 22px;
    height: 22px;
    color: #ef4444;
}

.delete-modal-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.delete-modal-body {
    padding: 20px 24px;
}

.delete-modal-body p {
    margin: 0 0 8px 0;
    font-size: 14px;
    color: #334155;
    line-height: 1.5;
}

.delete-modal-body strong {
    color: #0f172a;
    font-weight: 600;
}

.delete-modal-warning {
    font-size: 12px !important;
    color: #94a3b8 !important;
    margin-top: 12px !important;
    padding-top: 8px;
    border-top: 1px solid #f1f5f9;
}

.delete-modal-footer {
    display: flex;
    gap: 12px;
    padding: 16px 24px 24px 24px;
    background: #fafbfc;
}

.delete-modal-btn {
    flex: 1;
    padding: 10px 16px;
    border-radius: 40px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
    font-family: inherit;
}

.delete-modal-btn.cancel {
    background: #f1f5f9;
    color: #475569;
}

.delete-modal-btn.cancel:hover {
    background: #e2e8f0;
}

.delete-modal-btn.confirm {
    background: #ef4444;
    color: white;
}

.delete-modal-btn.confirm:hover {
    background: #dc2626;
    transform: scale(0.98);
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: scale(0.95) translateY(-10px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}
</style>

<script>
// Global variables for delete
let deleteFormAction = null;

function toggleProjMenu(btn) {
    const dd = btn.nextElementSibling;
    const isOpen = dd.classList.contains('open');
    document.querySelectorAll('.proj-dropdown.open').forEach(d => d.classList.remove('open'));
    if (!isOpen) dd.classList.add('open');
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.proj-kebab-wrap')) {
        document.querySelectorAll('.proj-dropdown.open').forEach(d => d.classList.remove('open'));
    }
});

// Handle click on card (redirect to tasks)
document.addEventListener('click', function(e) {
    const card = e.target.closest('.proj-card[data-href]');
    if (!card) return;
    if (e.target.closest('.proj-kebab-wrap') || e.target.closest('.proj-dd-item')) return;
    window.location.href = card.dataset.href;
});

// Handle double click on card
document.addEventListener('dblclick', function(e) {
    const card = e.target.closest('.proj-card');
    if (!card) return;
    if (e.target.closest('.proj-kebab-wrap') || e.target.closest('.proj-dd-item')) return;
    const href = card.getAttribute('data-href');
    if (href) window.location.href = href;
});

// Custom Delete Functions
function showDeleteModal(projectId, projectName, cardElement, deleteUrl) {
    document.getElementById('deleteProjectName').innerText = projectName;
    deleteFormAction = deleteUrl;
    
    const modal = document.getElementById('deleteModal');
    modal.style.display = 'flex';
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.style.display = 'none';
    deleteFormAction = null;
}

function confirmDelete() {
    if (deleteFormAction) {
        // Create and submit form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = deleteFormAction;
        form.innerHTML = '@csrf @method('DELETE')';
        document.body.appendChild(form);
        form.submit();
    }
    closeDeleteModal();
}

// Close modal when clicking overlay
document.addEventListener('click', function(e) {
    const modal = document.getElementById('deleteModal');
    if (modal && modal.style.display === 'flex') {
        if (e.target.classList.contains('delete-modal-overlay')) {
            closeDeleteModal();
        }
    }
});

// Escape key to close modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('deleteModal');
        if (modal && modal.style.display === 'flex') {
            closeDeleteModal();
        }
    }
});
</script>