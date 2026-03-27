@extends('layouts.app')
@section('title', 'Workload')

@push('styles')
<style>
/* ─── Page Header ────────────────────────────── */
.wl-pg-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 26px 28px 20px;
    gap: 12px;
    flex-wrap: wrap;
}
.wl-pg-title {
    font-size: 21px;
    font-weight: 600;
    letter-spacing: -0.3px;
    color: var(--text-1);
}
.wl-pg-subtitle {
    font-size: 12.5px;
    color: var(--text-3);
    margin-top: 3px;
}

/* ─── Custom Dropdown ─────────────────────────── */
.custom-dropdown {
    position: relative;
    display: inline-block;
    min-width: 220px;
}
.dropdown-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 8px 14px;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    cursor: pointer;
    font-size: 13px;
    color: var(--text-1);
    transition: all 0.2s ease;
}
.dropdown-trigger:hover {
    border-color: #3b82f6;
    background: #f8fafc;
}
.dropdown-trigger .trigger-text {
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.dropdown-chevron {
    width: 14px;
    height: 14px;
    transition: transform 0.2s ease;
    flex-shrink: 0;
}
.custom-dropdown.open .dropdown-chevron {
    transform: rotate(180deg);
}
.dropdown-menu {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    z-index: 1000;
    max-height: 320px;
    overflow-y: auto;
    display: none;
    animation: dropdownFadeIn 0.15s ease;
}
.custom-dropdown.open .dropdown-menu {
    display: block;
}
.dropdown-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    cursor: pointer;
    font-size: 13px;
    color: var(--text-2);
    transition: all 0.15s;
}
.dropdown-item:hover {
    background: #f1f5f9;
    color: var(--text-1);
}
.dropdown-item.active {
    background: #eff6ff;
    color: #3b82f6;
    font-weight: 500;
}
.dropdown-item.active .item-dot {
    background: #3b82f6;
}
.dropdown-item .item-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #d1d5db;
    flex-shrink: 0;
}
.dropdown-item .item-text {
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.dropdown-divider {
    height: 1px;
    background: var(--border);
    margin: 4px 0;
}
@keyframes dropdownFadeIn {
    from {
        opacity: 0;
        transform: translateY(-4px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ─── Project Info Card ───────────────────────── */
.wl-project-info {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    color: white;
}
.wl-project-name {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 8px;
}
.wl-project-desc {
    font-size: 13px;
    opacity: 0.9;
}
.wl-project-stats {
    display: flex;
    gap: 32px;
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
}
.wl-stat-item {
    display: flex;
    flex-direction: column;
}
.wl-stat-value {
    font-size: 24px;
    font-weight: 700;
}
.wl-stat-label {
    font-size: 11px;
    opacity: 0.8;
    margin-top: 4px;
}

/* ─── Body ───────────────────────────────────── */
.wl-pg-body {
    padding: 0 28px 32px;
}

/* ─── Member Card ────────────────────────────── */
.wl-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 20px;
    margin-bottom: 16px;
    transition: all 0.2s ease;
}
.wl-card:hover {
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
    transform: translateY(-1px);
}

/* Top row: avatar + info + stats */
.wl-card-top {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 18px;
    flex-wrap: wrap;
}

.wl-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 700;
    color: white;
    flex-shrink: 0;
    overflow: hidden;
}
.wl-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.wl-member-info {
    flex: 1;
    min-width: 150px;
}
.wl-member-name {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-1);
    margin-bottom: 6px;
}
.wl-member-role {
    font-size: 12px;
    color: var(--text-3);
    display: inline-block;
    background: #f1f5f9;
    padding: 3px 10px;
    border-radius: 20px;
}

/* Stats: Total / Done / Active */
.wl-stats {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #f8fafc;
    padding: 8px 18px;
    border-radius: 40px;
}
.wl-stats span {
    font-size: 12px;
    color: var(--text-2);
}
.wl-stats strong {
    color: var(--text-1);
    font-weight: 700;
    font-size: 14px;
    margin-left: 6px;
}

/* Capacity bar row */
.wl-capacity-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}
.wl-capacity-label {
    font-size: 12px;
    font-weight: 500;
    color: var(--text-2);
    flex-shrink: 0;
    width: 70px;
}
.wl-capacity-track {
    flex: 1;
    height: 8px;
    background: #e5e7eb;
    border-radius: 99px;
    overflow: hidden;
}
.wl-capacity-fill {
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, #3b82f6, #60a5fa);
    transition: width 0.4s ease;
}
.wl-capacity-pct {
    font-size: 12px;
    font-weight: 600;
    color: var(--text-1);
    flex-shrink: 0;
    width: 45px;
    text-align: right;
}

/* Task pills */
.wl-task-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.wl-task-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f8fafc;
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 5px 12px;
    font-size: 12px;
    color: var(--text-2);
    white-space: nowrap;
    overflow: hidden;
    max-width: 260px;
    text-overflow: ellipsis;
    transition: all 0.15s;
}
.wl-task-pill:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}
.wl-task-pill .task-status {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}
.wl-task-pill .task-status.todo {
    background: #94a3b8;
}
.wl-task-pill .task-status.in-progress {
    background: #3b82f6;
}
.wl-task-pill .task-status.review {
    background: #f59e0b;
}
.wl-task-pill .task-status.done {
    background: #10b981;
}

/* Empty state */
.wl-empty {
    text-align: center;
    padding: 80px 20px;
    background: #fafbfc;
    border-radius: 20px;
    border: 1px dashed var(--border);
}
.wl-empty-icon {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.5;
}
.wl-empty p {
    font-size: 14px;
    color: var(--text-3);
}
.wl-empty .btn-primary {
    display: inline-block;
    margin-top: 16px;
    padding: 8px 20px;
    background: #3b82f6;
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.2s;
}
.wl-empty .btn-primary:hover {
    background: #2563eb;
    transform: translateY(-1px);
}
</style>
@endpush

@section('content')

    {{-- Header --}}
    <div class="wl-pg-header">
        <div>
            <h1 class="wl-pg-title">Workload</h1>
            <p class="wl-pg-subtitle">Team workload distribution by project</p>
        </div>

        {{-- Custom Dropdown Filter --}}
        <div class="custom-dropdown" id="projectDropdown">
            <div class="dropdown-trigger" onclick="toggleDropdown()">
                <span class="trigger-text" id="selectedProjectName">
                    @if(isset($selectedProjectId) && $selectedProjectId)
                        {{ $selectedProject->name ?? 'All Projects' }}
                    @else
                        All Projects
                    @endif
                </span>
                <svg class="dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </div>
            <div class="dropdown-menu">
                <div class="dropdown-item {{ !isset($selectedProjectId) ? 'active' : '' }}" data-project-id="" data-project-name="All Projects" onclick="selectProject('', 'All Projects')">
                    <span class="item-dot"></span>
                    <span class="item-text">All Projects</span>
                </div>
                @if(isset($projects) && $projects->isNotEmpty())
                    <div class="dropdown-divider"></div>
                    @foreach ($projects as $proj)
                        <div class="dropdown-item {{ (isset($selectedProjectId) && $selectedProjectId == $proj->id) ? 'active' : '' }}" 
                             data-project-id="{{ $proj->id }}" 
                             data-project-name="{{ $proj->name }}"
                             onclick="selectProject('{{ $proj->id }}', '{{ addslashes($proj->name) }}')">
                            <span class="item-dot" style="background: {{ $proj->color ?? '#3b82f6' }}"></span>
                            <span class="item-text">{{ $proj->name }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    {{-- Body --}}
    <div class="wl-pg-body">

        @if(isset($selectedProject) && $selectedProject)
            {{-- Project Info Card --}}
            <div class="wl-project-info">
                <div class="wl-project-name">{{ $selectedProject->name }}</div>
                @if($selectedProject->description)
                    <div class="wl-project-desc">{{ $selectedProject->description }}</div>
                @endif
                <div class="wl-project-stats">
                    <div class="wl-stat-item">
                        <div class="wl-stat-value">{{ $projectStats['total_members'] ?? 0 }}</div>
                        <div class="wl-stat-label">Members</div>
                    </div>
                    <div class="wl-stat-item">
                        <div class="wl-stat-value">{{ $projectStats['total_tasks'] ?? 0 }}</div>
                        <div class="wl-stat-label">Total Tasks</div>
                    </div>
                    <div class="wl-stat-item">
                        <div class="wl-stat-value">{{ $projectStats['completed_tasks'] ?? 0 }}</div>
                        <div class="wl-stat-label">Completed</div>
                    </div>
                    <div class="wl-stat-item">
                        <div class="wl-stat-value">{{ $projectStats['active_tasks'] ?? 0 }}</div>
                        <div class="wl-stat-label">In Progress</div>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($members) && $members->isNotEmpty())
            @foreach ($members as $member)
                @php
                    $user = $member['user'];
                    $initials = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0]))->take(2)->join('');
                    
                    $statusClass = function($statusName) {
                        return match(true) {
                            str_contains($statusName, 'Progress') => 'in-progress',
                            str_contains($statusName, 'Review') => 'review',
                            str_contains($statusName, 'Done') => 'done',
                            default => 'todo'
                        };
                    };
                @endphp

                <div class="wl-card">
                    {{-- Top row --}}
                    <div class="wl-card-top">

                        {{-- Avatar --}}
                        <div class="wl-avatar">
                            @if ($user->avatar ?? $user->profile_photo_path ?? null)
                                <img src="{{ asset($user->avatar ?? $user->profile_photo_path) }}"
                                     alt="{{ $user->name }}">
                            @else
                                {{ $initials }}
                            @endif
                        </div>

                        {{-- Name + Role --}}
                        <div class="wl-member-info">
                            <div class="wl-member-name">{{ $user->name }}</div>
                            <span class="wl-member-role">{{ $member['role'] ?? 'Member' }}</span>
                        </div>

                        {{-- Stats --}}
                        <div class="wl-stats">
                            <span>Total <strong>{{ $member['total'] }}</strong></span>
                            <span>Done <strong>{{ $member['done'] }}</strong></span>
                            <span>Active <strong>{{ $member['active'] }}</strong></span>
                        </div>

                    </div>

                    {{-- Capacity bar --}}
                    <div class="wl-capacity-row">
                        <span class="wl-capacity-label">Capacity</span>
                        <div class="wl-capacity-track">
                            <div class="wl-capacity-fill" style="width: {{ min($member['capacity'], 100) }}%"></div>
                        </div>
                        <span class="wl-capacity-pct">{{ round($member['capacity']) }}%</span>
                    </div>

                    {{-- Active task pills with status indicators --}}
                    @if(isset($member['activeTasks']) && $member['activeTasks']->isNotEmpty())
                        <div class="wl-task-pills">
                            @foreach ($member['activeTasks']->take(5) as $task)
                                @php
                                    $statusName = $task->status->name ?? 'To Do';
                                    $statusCls = $statusClass($statusName);
                                @endphp
                                <span class="wl-task-pill" title="{{ $task->title }}">
                                    <span class="task-status {{ $statusCls }}"></span>
                                    {{ Str::limit($task->title, 30) }}
                                </span>
                            @endforeach
                            @if ($member['active'] > 5)
                                <span class="wl-task-pill">
                                    +{{ $member['active'] - 5 }} more
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="wl-task-pills">
                            <span class="wl-task-pill" style="background:#f8fafc; color:#94a3b8;">
                                No active tasks
                            </span>
                        </div>
                    @endif
                </div>
            @endforeach
        @else
            <div class="wl-empty">
                <div class="wl-empty-icon">📊</div>
                @if(isset($selectedProjectId) && $selectedProjectId)
                    <p>No workload data found for <strong>{{ $selectedProject->name ?? 'this project' }}</strong></p>
                    <p>Add members to this project and assign tasks to see workload distribution.</p>
                    <a href="{{ route('projects.show', $selectedProjectId) }}" class="btn-primary">Manage Project</a>
                @else
                    <p>Select a project to view team workload distribution</p>
                    <p>Workload data will appear here once you select a project from the dropdown above.</p>
                @endif
            </div>
        @endif

    </div>

@endsection

@push('scripts')
<script>
// Custom Dropdown Functions
function toggleDropdown() {
    const dropdown = document.getElementById('projectDropdown');
    dropdown.classList.toggle('open');
}

function selectProject(projectId, projectName) {
    // Update selected text
    document.getElementById('selectedProjectName').textContent = projectName;
    
    // Close dropdown
    const dropdown = document.getElementById('projectDropdown');
    dropdown.classList.remove('open');
    
    // Update active state in dropdown items
    document.querySelectorAll('.dropdown-item').forEach(item => {
        item.classList.remove('active');
    });
    const selectedItem = Array.from(document.querySelectorAll('.dropdown-item')).find(
        item => item.getAttribute('data-project-id') === projectId
    );
    if (selectedItem) {
        selectedItem.classList.add('active');
    } else if (!projectId) {
        document.querySelector('.dropdown-item[data-project-id=""]').classList.add('active');
    }
    
    // Submit form to reload page with selected project
    if (projectId) {
        window.location.href = '{{ route("workload.index") }}?project_id=' + projectId;
    } else {
        window.location.href = '{{ route("workload.index") }}';
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('projectDropdown');
    if (dropdown && !dropdown.contains(event.target)) {
        dropdown.classList.remove('open');
    }
});

// Close dropdown on escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const dropdown = document.getElementById('projectDropdown');
        if (dropdown) {
            dropdown.classList.remove('open');
        }
    }
});
</script>
@endpush