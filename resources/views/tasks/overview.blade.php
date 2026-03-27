@extends('layouts.app')
@section('title', 'Tasks Overview')

@push('styles')
    @include('components.tasks.styles')
    <style>
        /* ── Progress Section ─────────────────────── */
        .task-stats-grid {
            margin-bottom: 28px;
        }

        /* ── Progress Section ─────────────────────── */
        .task-progress-section {
            margin-top: 0;
            margin-bottom: 28px;
        }

        .task-progress-section-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-2);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 14px;
        }

        /* Project Progress Card */
        .proj-progress-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 18px 20px;
            cursor: pointer;
            transition: box-shadow .18s, transform .18s;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .proj-progress-card:hover {
            box-shadow: 0 4px 18px rgba(0,0,0,.07);
            transform: translateY(-1px);
        }

        /* Card top row */
        .proj-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        .proj-card-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }
        .proj-card-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700;
            flex-shrink: 0;
        }
        .proj-card-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-1);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .proj-card-desc {
            font-size: 12px;
            color: var(--text-3);
            margin-top: 1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .proj-card-menu {
            background: none; border: none;
            cursor: pointer; color: var(--text-3);
            padding: 2px 4px; border-radius: 4px;
            flex-shrink: 0; line-height: 0;
        }
        .proj-card-menu:hover { background: #F3F4F6; color: var(--text-1); }

        /* Progress row */
        .proj-progress-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-2);
        }
        .proj-progress-pct {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-1);
        }

        /* Segmented bar */
        .seg-bar-wrap {
            width: 100%;
            height: 6px;
            border-radius: 99px;
            background: #F3F4F6;
            display: flex;
            overflow: hidden;
            gap: 2px;
        }
        .seg-bar-segment {
            flex: 1;
            height: 100%;
            border-radius: 0;
            transition: opacity .2s;
        }
        .seg-bar-segment:first-child { border-radius: 99px 0 0 99px; }
        .seg-bar-segment:last-child  { border-radius: 0 99px 99px 0; }
        .seg-bar-segment.done        { background: #3B82F6; }
        .seg-bar-segment.in-progress { background: #2DD4BF; }
        .seg-bar-segment.review      { background: #F59E0B; }
        .seg-bar-segment.todo        { background: #E5E7EB; }

        /* Card footer */
        .proj-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .proj-task-count {
            font-size: 12px;
            color: var(--text-2);
        }
        .proj-card-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .proj-due {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 11.5px;
            color: var(--text-3);
        }
        .proj-due svg { width: 12px; height: 12px; }
        .proj-avatars {
            display: flex;
            align-items: center;
        }
        .proj-av {
            width: 22px; height: 22px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 8px; font-weight: 700;
            border: 1.5px solid var(--card-bg);
            margin-left: -6px;
            text-transform: uppercase;
            color: #fff;
        }
        .proj-av:first-child { margin-left: 0; }

        /* Progress grid */
        .proj-progress-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 12px;
        }

        /* ── Breadcrumb Styles ── */
        .task-breadcrumb {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding: 0 28px;
        }
        .breadcrumb-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #3b82f6;
            text-decoration: none;
            padding: 6px 12px;
            background: #eff6ff;
            border-radius: 20px;
            transition: all .15s;
        }
        .breadcrumb-back:hover {
            background: #dbeafe;
            color: #2563eb;
        }
        .breadcrumb-separator {
            color: #94a3b8;
            font-size: 14px;
        }
        .breadcrumb-current {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .breadcrumb-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
        }
        .breadcrumb-name {
            font-weight: 600;
            color: #0f172a;
        }

        /* Button Manage Members */
        .btn-manage-members {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-left: auto;
        }

        .btn-manage-members:hover {
            background: #3b82f6;
            border-color: #3b82f6;
            color: white;
        }

        .btn-manage-members svg {
            width: 14px;
            height: 14px;
        }

        .btn-manage-members:hover svg {
            stroke: white;
        }

        /* ── Detail Modal ─────────────────────────── */
        .proj-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.35);
            z-index: 500;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .proj-modal-overlay.open {
            display: flex;
        }
        .proj-modal {
            background: var(--card-bg);
            border-radius: 14px;
            width: 100%;
            max-width: 560px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,.18);
            animation: modalIn .18s ease;
        }
        @keyframes modalIn {
            from { opacity:0; transform:scale(.96) translateY(8px); }
            to   { opacity:1; transform:scale(1)   translateY(0); }
        }
        .proj-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 20px 14px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
        }
        .proj-modal-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-1);
        }
        .proj-modal-sub {
            font-size: 12px;
            color: var(--text-3);
            margin-top: 2px;
        }
        .proj-modal-close {
            background: none; border: none;
            cursor: pointer; color: var(--text-3);
            padding: 4px; border-radius: 6px;
            line-height: 0; flex-shrink: 0;
        }
        .proj-modal-close:hover { background: #F3F4F6; color: var(--text-1); }
        .proj-modal-body { padding: 20px; }

        /* Modal stat row */
        .modal-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 20px;
        }
        .modal-stat {
            background: #F9FAFB;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            text-align: center;
        }
        .modal-stat-num {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-1);
        }
        .modal-stat-label {
            font-size: 11px;
            color: var(--text-3);
            margin-top: 2px;
        }

        /* Modal segmented bar (bigger) */
        .modal-seg-bar-wrap {
            width: 100%;
            height: 10px;
            border-radius: 99px;
            background: #F3F4F6;
            display: flex;
            overflow: hidden;
            gap: 2px;
            margin-bottom: 8px;
        }
        .modal-seg-label {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-1);
            margin-bottom: 10px;
        }
        .modal-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .modal-legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: var(--text-2);
        }
        .modal-legend-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* Task list in modal */
        .modal-task-list-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-2);
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-bottom: 8px;
        }
        .modal-task-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 9px 12px;
            border-radius: 8px;
            background: #F9FAFB;
            border: 1px solid var(--border);
            margin-bottom: 6px;
        }
        .modal-task-left {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }
        .modal-task-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .modal-task-title {
            font-size: 13px;
            color: var(--text-1);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .modal-task-badge {
            font-size: 10.5px;
            font-weight: 500;
            padding: 2px 8px;
            border-radius: 20px;
            white-space: nowrap;
            flex-shrink: 0;
        }
    </style>
@endpush

@section('content')

    {{-- Flash --}}
    @if(session('success'))
        <div class="task-flash task-flash-ok">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="task-flash task-flash-err">{{ session('error') }}</div>
    @endif

    {{-- Header --}}
    @include('components.tasks.header', [
        'btnLabel' => 'New Project',
        'btnRoute' => 'projects.create',
    ])

    {{-- Filter Info Bar (if project selected) --}}
    @if(isset($selectedProject) && $selectedProject)
        @php
            $selectedProjectId = $selectedProject->id;
        @endphp
        <div style="margin: 0 28px 16px 28px; padding: 10px 16px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <span style="font-size: 13px; color: #6B7280;">Showing tasks for project:</span>
                <strong style="margin-left: 8px; color: #1F2937;">{{ $selectedProject->name ?? 'Unknown' }}</strong>
            </div>
            <a href="{{ route('tasks.overview') }}?clear_project=1" 
            style="font-size: 12px; color: #6366F1; text-decoration: none; padding: 4px 8px; border-radius: 6px;">
                ✕ Clear filter
            </a>
        </div>
    @endif

    {{-- ========== BREADCRUMB WITH MANAGE MEMBERS BUTTON ========== --}}
    @if(isset($selectedProject) && $selectedProject)
        @php
            $projectColor = $selectedProject->color ?? 'blue';
            $iconBg = [
                'blue' => '#EFF6FF', 'teal' => '#F0FDFA', 'yellow' => '#FFFBEB',
                'purple' => '#F5F3FF', 'pink' => '#FDF2F8', 'green' => '#F0FDF4'
            ][$projectColor] ?? '#EFF6FF';
            $iconColor = [
                'blue' => '#3b82f6', 'teal' => '#2DD4BF', 'yellow' => '#f59e0b',
                'purple' => '#8b5cf6', 'pink' => '#ec4899', 'green' => '#10b981'
            ][$projectColor] ?? '#3b82f6';
        @endphp
        
        <div class="task-breadcrumb">
            <button class="btn-manage-members" onclick="openMembersModal({{ $selectedProject->id }}, '{{ addslashes($selectedProject->name) }}')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                    <path d="M16 3.13a4 4 0 010 7.75"/>
                </svg>
                Manage Members
            </button>
        </div>
    @endif
    {{-- ============================================ --}}

    {{-- Tabs --}}
    @include('components.tasks.tabs', ['active' => 'overview'])

    {{-- Body --}}
    <div class="task-pg-body">

        {{-- ── Stat Cards ───────────────────────────── --}}
        <div class="task-stats-grid">
            @foreach ([
                ['label' => 'Total',       'value' => $stats['total']],
                ['label' => 'To Do',       'value' => $stats['todo']],
                ['label' => 'In Progress', 'value' => $stats['in_progress']],
                ['label' => 'Review',      'value' => $stats['review']],
                ['label' => 'Done',        'value' => $stats['done']],
            ] as $card)
                <div class="task-stat-card">
                    <div class="task-stat-num">{{ $card['value'] }}</div>
                    <div class="task-stat-label">{{ $card['label'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- ── Project Progress ─────────────────────── --}}
        @if(isset($projectProgress) && $projectProgress->count() > 0)
        <div class="task-progress-section">
            <div class="task-progress-section-title">Project Progress</div>
            <div class="proj-progress-grid">
                @php
                    $iconColors = [
                        ['bg' => '#DBEAFE', 'color' => '#1D4ED8'],
                        ['bg' => '#CCFBF1', 'color' => '#0F766E'],
                        ['bg' => '#FEF3C7', 'color' => '#92400E'],
                        ['bg' => '#EDE9FE', 'color' => '#6D28D9'],
                        ['bg' => '#FCE7F3', 'color' => '#9D174D'],
                        ['bg' => '#D1FAE5', 'color' => '#065F46'],
                    ];
                    $barColors = [
                        'done'        => '#3B82F6',
                        'in_progress' => '#2DD4BF',
                        'review'      => '#F59E0B',
                        'todo'        => '#E5E7EB',
                    ];
                    $statusColors = [
                        'done'        => ['bg' => '#DBEAFE', 'text' => '#1D4ED8'],
                        'in_progress' => ['bg' => '#CCFBF1', 'text' => '#0F766E'],
                        'review'      => ['bg' => '#FEF3C7', 'text' => '#92400E'],
                        'todo'        => ['bg' => '#F3F4F6', 'text' => '#6B7280'],
                    ];
                    $avatarColors = ['#3B82F6','#8B5CF6','#EC4899','#10B981','#F59E0B','#6366F1'];
                @endphp

                @foreach($projectProgress as $idx => $proj)
                    @php
                        $ic        = $iconColors[$idx % count($iconColors)];
                        $initial   = strtoupper(substr($proj->name, 0, 1));
                        $total     = $proj->tasks_count ?? 0;
                        $done      = $proj->done_count ?? 0;
                        $inProg    = $proj->in_progress_count ?? 0;
                        $review    = $proj->review_count ?? 0;
                        $todo      = max(0, $total - $done - $inProg - $review);
                        $pct       = $total > 0 ? round(($done / $total) * 100) : 0;
                        $members   = $proj->members ?? collect();
                    @endphp

                    {{-- Card --}}
                    <div class="proj-progress-card"
                         onclick="openProjectModal({{ $proj->id }})">

                        {{-- Top --}}
                        <div class="proj-card-top">
                            <div class="proj-card-left">
                                <div class="proj-card-icon"
                                     style="background:{{ $ic['bg'] }}; color:{{ $ic['color'] }};">
                                    {{ $initial }}
                                </div>
                                <div style="min-width:0;">
                                    <div class="proj-card-name">{{ $proj->name }}</div>
                                    <div class="proj-card-desc">{{ Str::limit($proj->description ?? '', 40) }}</div>
                                </div>
                            </div>
                            <button class="proj-card-menu" onclick="event.stopPropagation()">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="12" cy="5"  r="1.5"/>
                                    <circle cx="12" cy="12" r="1.5"/>
                                    <circle cx="12" cy="19" r="1.5"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Progress label --}}
                        <div class="proj-progress-row">
                            <span>Progress</span>
                            <span class="proj-progress-pct">{{ $pct }}%</span>
                        </div>

                        {{-- Segmented Bar --}}
                        @if($total > 0)
                            <div class="seg-bar-wrap">
                                @for($s = 0; $s < $total; $s++)
                                    @php
                                        if ($s < $done)                        $cls = 'done';
                                        elseif ($s < $done + $inProg)         $cls = 'in-progress';
                                        elseif ($s < $done + $inProg + $review) $cls = 'review';
                                        else                                   $cls = 'todo';
                                    @endphp
                                    <div class="seg-bar-segment {{ $cls }}"
                                         title="{{ ucfirst(str_replace('-',' ',$cls)) }}"></div>
                                @endfor
                            </div>
                        @else
                            <div class="seg-bar-wrap">
                                <div class="seg-bar-segment todo" style="flex:1;"></div>
                            </div>
                        @endif

                        {{-- Footer --}}
                        <div class="proj-card-foot">
                            <span class="proj-task-count">{{ $done }}/{{ $total }} tasks</span>
                            <div class="proj-card-right">
                                @if($proj->due_date)
                                    <div class="proj-due">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                                            <path d="M16 2v4M8 2v4M3 10h18"/>
                                        </svg>
                                        {{ \Carbon\Carbon::parse($proj->due_date)->format('M j') }}
                                    </div>
                                @endif
                                <div class="proj-avatars">
                                    @foreach($members->take(3) as $mi => $member)
                                        @php
                                            $parts = explode(' ', $member->name ?? 'U');
                                            $ini   = strtoupper(substr($parts[0],0,1) . (isset($parts[1]) ? substr($parts[1],0,1) : ''));
                                            $avc   = $avatarColors[$mi % count($avatarColors)];
                                        @endphp
                                        <div class="proj-av" style="background:{{ $avc }};"
                                             title="{{ $member->name }}">
                                            {{ $ini }}
                                        </div>
                                    @endforeach
                                    @if($members->count() > 3)
                                        <div class="proj-av" style="background:#E5E7EB;color:#6B7280;">
                                            +{{ $members->count() - 3 }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>{{-- end card --}}
                @endforeach
            </div>
        </div>
        @endif

        {{-- ── Panels: Overdue + Upcoming ──────────── --}}
        <div class="task-panels-row">

            {{-- Overdue Tasks --}}
            <div class="task-panel">
                <div class="task-panel-head">
                    <div class="task-panel-title panel-title-overdue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            <line x1="12" y1="9" x2="12" y2="13"/>
                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                        Overdue Tasks
                    </div>
                    <span class="task-panel-badge badge-red">{{ $overdueTasks->count() }}</span>
                </div>

                @forelse ($overdueTasks as $task)
                    <div class="deadline-row overdue-row">
                        <span class="deadline-title" title="{{ $task->title }}">
                            {{ $task->title }}
                        </span>
                        <span class="deadline-date overdue">
                            {{ $task->due_date->format('M d') }}
                        </span>
                    </div>
                @empty
                    <p class="task-empty-msg">No overdue tasks</p>
                @endforelse
            </div>

            {{-- Upcoming Deadlines --}}
            <div class="task-panel">
                <div class="task-panel-head">
                    <div class="task-panel-title panel-title-deadline">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        Upcoming Deadlines
                    </div>
                    <span class="task-panel-badge badge-amber">{{ $upcomingDeadlines->count() }}</span>
                </div>

                @forelse ($upcomingDeadlines as $task)
                    <div class="deadline-row">
                        <span class="deadline-title" title="{{ $task->title }}">
                            {{ $task->title }}
                        </span>
                        <span class="deadline-date">
                            {{ $task->due_date->format('M d') }}
                        </span>
                    </div>
                @empty
                    <p class="task-empty-msg">No upcoming deadlines</p>
                @endforelse
            </div>

        </div>{{-- end panels-row --}}

    </div>{{-- end pg-body --}}

    {{-- ── Project Detail Modal ─────────────────────── --}}
    <div class="proj-modal-overlay" id="proj-modal-overlay"
         onclick="closeProjectModal(event)">
        <div class="proj-modal" id="proj-modal">

            <div class="proj-modal-head">
                <div>
                    <div class="proj-modal-title" id="modal-proj-name">Project</div>
                    <div class="proj-modal-sub" id="modal-proj-desc"></div>
                </div>
                <button class="proj-modal-close" onclick="closeModal()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="proj-modal-body">

                {{-- Stat row --}}
                <div class="modal-stats" id="modal-stats"></div>

                {{-- Big segmented bar --}}
                <div class="modal-seg-label">Progress Overview</div>
                <div class="modal-seg-bar-wrap" id="modal-seg-bar"></div>
                <div class="modal-legend" id="modal-legend"></div>

                {{-- Task list --}}
                <div class="modal-task-list-title">Tasks</div>
                <div id="modal-task-list">
                    <p style="font-size:13px;color:var(--text-3);">Loading...</p>
                </div>

            </div>
        </div>
    </div>

    {{-- Include Members Modal (dipisahkan ke file terpisah) --}}
    @include('components.project.members-modal')

@endsection

@push('scripts')
<script>
/* ── Project data from PHP ─────────────────── */
const projectData = @json($projectProgress ?? collect());

const STATUS_META = {
    done:        { label: 'Done',        color: '#3B82F6', bg: '#DBEAFE', text: '#1D4ED8' },
    in_progress: { label: 'In Progress', color: '#2DD4BF', bg: '#CCFBF1', text: '#0F766E' },
    review:      { label: 'Review',      color: '#F59E0B', bg: '#FEF3C7', text: '#92400E' },
    todo:        { label: 'To Do',       color: '#E5E7EB', bg: '#F3F4F6', text: '#6B7280' },
};

// ========== HELPER FUNCTIONS ==========
function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function getInitials(name) {
    if (!name) return '?';
    return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
}

function showToast(message, type) {
    let toast = document.getElementById('customToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'customToast';
        toast.style.cssText = `
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: ${type === 'success' ? '#10b981' : '#ef4444'};
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);
            z-index: 11000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
        `;
        document.body.appendChild(toast);
    }
    
    toast.style.background = type === 'success' ? '#10b981' : '#ef4444';
    toast.textContent = message;
    toast.style.transform = 'translateX(0)';
    
    setTimeout(() => {
        toast.style.transform = 'translateX(400px)';
    }, 3000);
}

// ========== PROJECT MODAL FUNCTIONS ==========
function openProjectModal(projectId) {
    const proj = projectData.find(p => p.id === projectId);
    if (!proj) return;

    const total   = proj.tasks_count    || 0;
    const done    = proj.done_count     || 0;
    const inProg  = proj.in_progress_count || 0;
    const review  = proj.review_count   || 0;
    const todo    = Math.max(0, total - done - inProg - review);
    const tasks   = proj.tasks          || [];

    document.getElementById('modal-proj-name').textContent = proj.name;
    document.getElementById('modal-proj-desc').textContent = proj.description || '';

    const statsEl = document.getElementById('modal-stats');
    statsEl.innerHTML = [
        { num: total,  label: 'Total' },
        { num: todo,   label: 'To Do' },
        { num: inProg, label: 'In Progress' },
        { num: done,   label: 'Done' },
    ].map(s => `
        <div class="modal-stat">
            <div class="modal-stat-num">${s.num}</div>
            <div class="modal-stat-label">${s.label}</div>
        </div>
    `).join('');

    const barEl = document.getElementById('modal-seg-bar');
    if (total > 0) {
        let segs = '';
        for (let i = 0; i < total; i++) {
            let color;
            if      (i < done)                   color = STATUS_META.done.color;
            else if (i < done + inProg)           color = STATUS_META.in_progress.color;
            else if (i < done + inProg + review)  color = STATUS_META.review.color;
            else                                  color = STATUS_META.todo.color;
            segs += `<div style="flex:1;height:100%;background:${color};"></div>`;
        }
        barEl.innerHTML = segs;
        barEl.style.gap = '2px';
    } else {
        barEl.innerHTML = `<div style="flex:1;height:100%;background:#E5E7EB;border-radius:99px;"></div>`;
    }

    document.getElementById('modal-legend').innerHTML = [
        { key:'done',        count: done   },
        { key:'in_progress', count: inProg },
        { key:'review',      count: review },
        { key:'todo',        count: todo   },
    ].map(l => {
        const m = STATUS_META[l.key];
        return `
            <div class="modal-legend-item">
                <div class="modal-legend-dot" style="background:${m.color};"></div>
                ${m.label} (${l.count})
            </div>
        `;
    }).join('');

    const listEl = document.getElementById('modal-task-list');
    if (tasks.length > 0) {
        listEl.innerHTML = tasks.map(t => {
            const rawStatus = (t.status?.name || 'todo').toLowerCase().replace(/\s+/g, '_');
            const sKey = rawStatus === 'in_progress' ? 'in_progress' : rawStatus;
            const m = STATUS_META[sKey] || STATUS_META.todo;
            return `
                <div class="modal-task-row">
                    <div class="modal-task-left">
                        <div class="modal-task-dot" style="background:${m.color};"></div>
                        <div class="modal-task-title">${escHtml(t.title || 'Untitled')}</div>
                    </div>
                    <span class="modal-task-badge" style="background:${m.bg};color:${m.text};">
                        ${m.label}
                    </span>
                </div>
            `;
        }).join('');
    } else {
        listEl.innerHTML = `<p style="font-size:13px;color:var(--text-3);">No tasks in this project.</p>`;
    }

    document.getElementById('proj-modal-overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('proj-modal-overlay').classList.remove('open');
    document.body.style.overflow = '';
}

function closeProjectModal(e) {
    if (e.target === document.getElementById('proj-modal-overlay')) closeModal();
}

// ========== EVENT LISTENERS ==========
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeModal();
        if (typeof closeMembersModal === 'function') {
            closeMembersModal();
        }
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const projectSelect = document.querySelector('select[name="project_id"]');
    if (projectSelect) {
        projectSelect.addEventListener('change', function() {
            const projectId = this.value;
            if (projectId) {
                localStorage.setItem('selected_project_id', projectId);
            } else {
                localStorage.removeItem('selected_project_id');
            }
        });
    }
    
    const savedProjectId = localStorage.getItem('selected_project_id');
    if (savedProjectId && !window.location.search.includes('project_id')) {
        window.location.href = window.location.pathname + '?project_id=' + savedProjectId;
    }
});
</script>
@endpush