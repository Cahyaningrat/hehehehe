@extends('layouts.app')
@section('title', 'Timeline')

@push('styles')
    @include('components.tasks.styles')
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
    /* ─── Design Tokens ──────────────────────────── */
    :root {
        --tl-accent:      #1158e5ff;       /* abu-abu */
        --tl-accent-dim:  rgba(107,114,128,.08);
        --tl-today:       #1d5fe3ff;
        --tl-today-bg:    rgba(107,114,128,.05);
        --tl-bar:         #296bdcff;
        --tl-bar-done:    #5887d8ff;
        --tl-border:      #E2E8F0;
        --tl-border-soft: #F1F5F9;
        --tl-bg:          #F8FAFC;
        --tl-text-1:      #0F172A;
        --tl-text-2:      #475569;
        --tl-text-3:      #94A3B8;
        --tl-radius:      10px;
        --tl-shadow:      0 1px 8px rgba(0,0,0,.06), 0 4px 20px rgba(0,0,0,.04);
    }

    /* ─── Controls ───────────────────────────────── */
    .tl-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .tl-mode-toggle {
        display: flex;
        background: #fff;
        border: 1px solid var(--tl-border);
        border-radius: 8px;
        padding: 3px;
        gap: 2px;
    }
    .tl-mode-btn {
        padding: 5px 18px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12.5px; font-weight: 500;
        border: none;
        background: transparent;
        color: var(--tl-text-3);
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        border-radius: 5px;
        transition: all .14s ease;
        letter-spacing: .01em;
    }
    .tl-mode-btn.active {
        background: var(--tl-accent);
        color: #fff;
    }
    .tl-mode-btn:not(.active):hover {
        color: var(--tl-text-1);
        background: var(--tl-bg);
    }

    /* Legend */
    .tl-legend {
        display: flex; gap: 16px; align-items: center;
    }
    .tl-legend-item {
        display: flex; align-items: center; gap: 6px;
        font-size: 11.5px; color: var(--tl-text-3);
        font-family: 'DM Sans', sans-serif;
    }
    .tl-legend-swatch {
        width: 20px; height: 4px; border-radius: 99px;
        background: var(--tl-bar);
    }

    /* ─── Card Shell ─────────────────────────────── */
    .tl-outer {
        background: #fff;
        border: 1px solid var(--tl-border);
        border-radius: var(--tl-radius);
        box-shadow: var(--tl-shadow);
        overflow: hidden;
    }
    .tl-scroll {
        overflow-x: auto;
        overflow-y: visible;
    }
    .tl-scroll::-webkit-scrollbar { height: 5px; }
    .tl-scroll::-webkit-scrollbar-track { background: transparent; }
    .tl-scroll::-webkit-scrollbar-thumb {
        background: #CBD5E1;
        border-radius: 99px;
    }
    .tl-scroll::-webkit-scrollbar-thumb:hover { background: #94A3B8; }

    /* ─── Table ──────────────────────────────────── */
    .tl-table {
        border-collapse: collapse;
        min-width: 100%;
        table-layout: fixed;
        font-family: 'DM Sans', sans-serif;
    }

    /* ── Month row ──────────────────── */
    .tl-month-row th {
        background: var(--tl-bg);
        border-bottom: none;
        padding: 0;
    }
    .tl-month-sticky {
        padding: 8px 16px;
        font-size: 10px; font-weight: 600;
        color: var(--tl-text-3);
        letter-spacing: .1em;
        text-transform: uppercase;
        font-family: 'DM Mono', monospace;
        position: sticky; left: 0; z-index: 3;
        background: var(--tl-bg);
        border-right: 1px solid var(--tl-border);
        text-align: left;
    }
    .tl-month-group-cell { background: var(--tl-bg); }
    .tl-month-group-inner {
        font-size: 9.5px; font-weight: 600;
        color: #CBD5E1;
        letter-spacing: .1em; text-transform: uppercase;
        text-align: center; padding: 8px 0;
        font-family: 'DM Mono', monospace;
    }

    /* ── Day header row ─────────────── */
    .tl-days-row {
        border-bottom: 1px solid var(--tl-border);
        background: var(--tl-bg);
    }
    .tl-head-task {
        padding: 9px 16px;
        text-align: left;
        font-size: 10px; font-weight: 600;
        color: var(--tl-text-3);
        letter-spacing: .08em; text-transform: uppercase;
        position: sticky; left: 0; z-index: 3;
        background: var(--tl-bg);
        border-right: 1px solid var(--tl-border);
    }
    .tl-head-date {
        width: 32px; min-width: 32px;
        padding: 7px 0;
        text-align: center;
        font-size: 10.5px; color: var(--tl-text-3); font-weight: 400;
        border-right: 1px solid var(--tl-border-soft);
        user-select: none;
        font-family: 'DM Mono', monospace;
        transition: color .1s;
    }
    .tl-head-date.today-col {
        color: var(--tl-accent);
        font-weight: 700;
    }
    .tl-head-date.today-col .tl-today-dot {
        display: block;
        width: 3px; height: 3px;
        background: var(--tl-accent);
        border-radius: 50%;
        margin: 3px auto 0;
    }
    .tl-today-dot { display: none; }
    .tl-head-date.weekend-col { color: #CBD5E1; }

    /* ── Body rows ──────────────────── */
    .tl-table tbody tr {
        border-bottom: 1px solid var(--tl-border-soft);
        transition: background .08s;
    }
    .tl-table tbody tr:last-child { border-bottom: none; }

    .tl-table tbody tr:hover .tl-task-name { background: #F8FAFC !important; }
    .tl-table tbody tr:hover .tl-cell      { background: #F8FAFC; }
    .tl-table tbody tr:hover .tl-cell.today-col { background: rgba(107,114,128,.04) !important; }

    .tl-task-name {
        height: 42px;
        padding: 0 16px;
        font-size: 12.5px; font-weight: 400; color: var(--tl-text-1);
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        border-right: 1px solid var(--tl-border);
        background: #fff;
        position: sticky; left: 0; z-index: 1;
        vertical-align: middle;
        transition: background .08s;
    }
    .tl-task-name-inner {
        display: flex; align-items: center; gap: 8px;
    }
    .tl-row-num {
        font-size: 9.5px; color: #CBD5E1;
        font-family: 'DM Mono', monospace;
        min-width: 14px; text-align: right; flex-shrink: 0;
    }

    .tl-cell {
        width: 32px; min-width: 32px;
        height: 42px;
        padding: 0; position: relative;
        border-right: 1px solid var(--tl-border-soft);
        background: #fff;
        transition: background .08s;
    }
    .tl-cell.today-col {
        background: var(--tl-today-bg) !important;
    }
    .tl-cell.today-col::before {
        content: '';
        position: absolute;
        top: 0; bottom: 0; left: 0;
        width: 1px;
        background: rgba(107,114,128,.2);
        z-index: 0;
    }
    .tl-cell.weekend-col { background: #FAFBFC; }

    /* ─── Gantt Bar (Abu-abu) ────────────────────── */
    .tl-bar {
        position: absolute;
        top: 50%; transform: translateY(-50%);
        height: 22px;
        display: flex; align-items: center;
        padding: 0 7px;
        font-size: 10px; color: #fff; font-weight: 500;
        white-space: nowrap; overflow: hidden;
        z-index: 2;
        cursor: pointer;
        background: var(--tl-bar);
        transition: all .2s ease;
        font-family: 'DM Sans', sans-serif;
        letter-spacing: .01em;
    }
    .tl-bar:hover {
        opacity: 0.9;
        transform: translateY(-50%) scaleY(1.08);
        box-shadow: 0 2px 8px rgba(107,114,128,.3);
    }

    /* Shape */
    .tl-bar-start  { border-radius: 4px 0 0 4px; left: 2px; right: 0; }
    .tl-bar-mid    { border-radius: 0; left: 0; right: 0; }
    .tl-bar-end    { border-radius: 0 4px 4px 0; left: 0; right: 2px; }
    .tl-bar-single { border-radius: 4px; left: 2px; right: 2px; }

    /* ─── Hover Modal (Lebih Lebar) ──────────────── */
    .tl-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        pointer-events: none;
    }
    .tl-modal.visible { display: block; }

    .tl-modal-card {
        background: #fff;
        border: 1px solid var(--tl-border);
        border-radius: 14px;
        box-shadow: 0 12px 40px rgba(0,0,0,.15), 0 4px 12px rgba(0,0,0,.08);
        width: 300px;
        overflow: hidden;
        font-family: 'DM Sans', sans-serif;
        animation: modalIn .16s cubic-bezier(.2,.8,.4,1);
    }
    @keyframes modalIn {
        from { opacity: 0; transform: translateY(6px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .tl-modal-header {
        padding: 14px 16px 12px;
        border-bottom: 1px solid var(--tl-border-soft);
        background: #fff;
    }
    .tl-modal-title {
        font-size: 14px; font-weight: 600; color: var(--tl-text-1);
        line-height: 1.4; word-break: break-word;
    }
    .tl-modal-project {
        font-size: 11px; color: var(--tl-text-3); margin-top: 4px;
        display: flex; align-items: center; gap: 4px;
    }
    .tl-modal-project svg {
        width: 12px; height: 12px;
    }

    .tl-modal-body {
        padding: 14px 16px;
        display: flex; flex-direction: column; gap: 10px;
    }
    .tl-modal-row {
        display: flex; align-items: center; gap: 10px;
        font-size: 12px; color: var(--tl-text-2);
    }
    .tl-modal-icon {
        width: 15px; height: 15px; flex-shrink: 0; color: var(--tl-text-3);
    }
    .tl-modal-label {
        color: var(--tl-text-3); font-size: 11px; font-weight: 500;
        min-width: 48px;
    }
    .tl-modal-value { 
        font-weight: 500; color: var(--tl-text-1); 
    }

    .tl-modal-footer {
        background: var(--tl-bg);
        padding: 10px 16px;
        border-top: 1px solid var(--tl-border-soft);
        font-size: 11px; color: var(--tl-text-3);
        display: flex; align-items: center; gap: 6px;
    }
    .tl-modal-duration {
        font-family: 'DM Mono', monospace;
        font-weight: 600; color: var(--tl-accent);
        font-size: 12px;
    }

    /* ─── Empty ──────────────────────────────────── */
    .tl-empty {
        text-align: center; padding: 64px 32px;
        font-size: 13px; color: var(--tl-text-3);
        font-family: 'DM Sans', sans-serif;
    }
    .tl-empty-icon { font-size: 28px; display: block; margin-bottom: 10px; opacity: .35; }
    </style>
@endpush

@section('content')

    @if(session('success'))
        <div class="task-flash task-flash-ok">{{ session('success') }}</div>
    @endif

    @include('components.tasks.header', ['btnLabel' => 'New Project', 'btnRoute' => 'projects.create'])

    {{-- Tambahkan di atas timeline --}}
    @if($selectedProjectId)
        @php
            $selectedProject = $projects->firstWhere('id', $selectedProjectId);
        @endphp
        <div style="padding: 10px 30px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; left: 90px;">
            <div>
                <span style="font-size: 12px; color: #6B7280;">Showing tasks for project:</span>
                <strong style="font-size: 13px; margin-left: 8px; color: #1F2937;">{{ $selectedProject->name ?? 'Unknown' }}</strong>
            </div>
            <a href="{{ route(request()->route()->getName()) }}?clear_project=1" 
            style="font-size: 12px; color: #6366F1; text-decoration: none; padding: 4px 8px; border-radius: 6px;">
                ✕ Clear filter
            </a>
        </div>
    @endif

    @include('components.tasks.tabs', ['active' => 'timeline'])

    <div class="task-pg-body">

        {{-- Controls --}}
        <div class="tl-controls">
            <div class="tl-mode-toggle">
                <a href="{{ route('tasks.timeline', array_merge(request()->query(), ['mode' => 'weekly'])) }}"
                   class="tl-mode-btn {{ $mode === 'weekly' ? 'active' : '' }}">Weekly</a>
                <a href="{{ route('tasks.timeline', array_merge(request()->query(), ['mode' => 'monthly'])) }}"
                   class="tl-mode-btn {{ $mode === 'monthly' ? 'active' : '' }}">Monthly</a>
            </div>

            <div class="tl-legend">
                <div class="tl-legend-item">
                    <div class="tl-legend-swatch"></div>
                    Task Duration
                </div>
            </div>
        </div>

        <div class="tl-outer">
            <div class="tl-scroll">

                @if ($tasks->isEmpty())
                    <div class="tl-empty">
                        <span class="tl-empty-icon">📋</span>
                        Belum ada task dengan start_date dan due_date.
                    </div>
                @else

                @php
                    $todayStr    = now()->toDateString();
                    $todayCarbon = now();
                    $weekendDays = [0, 6];

                    // Month groups for header
                    $monthGroups = [];
                    foreach ($dateCols as $col) {
                        $mk = $col->format('M Y');
                        $monthGroups[$mk] = ($monthGroups[$mk] ?? 0) + 1;
                    }
                @endphp

                <table class="tl-table">
                    <thead>
                        {{-- Day numbers --}}
                        <tr class="tl-days-row">
                            <th class="tl-head-task">Task</th>
                            @foreach ($dateCols as $col)
                                @php
                                    $dow   = (int) $col->format('w');
                                    $isWkd = in_array($dow, $weekendDays);
                                    $isTdy = $col->toDateString() === $todayStr;
                                @endphp
                                <th class="tl-head-date {{ $isTdy ? 'today-col' : ($isWkd ? 'weekend-col' : '') }}"
                                    title="{{ $col->format('l, d M Y') }}">
                                    {{ $col->format('j') }}
                                    <span class="tl-today-dot"></span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tasks as $idx => $task)
                            @php
                                $taskStart   = $task->start_date->toDateString();
                                $taskEnd     = $task->due_date->toDateString();
                                $duration    = $task->start_date->diffInDays($task->due_date) + 1;
                            @endphp
                            <tr>
                                {{-- Sticky task name --}}
                                <td class="tl-task-name" title="{{ $task->title }}">
                                    <div class="tl-task-name-inner">
                                        <span class="tl-row-num">{{ $idx + 1 }}</span>
                                        {{ Str::limit($task->title, 26) }}
                                    </div>
                                </td>

                                {{-- Date cells --}}
                                @foreach ($dateCols as $col)
                                    @php
                                        $colStr    = $col->toDateString();
                                        $isInRange = $colStr >= $taskStart && $colStr <= $taskEnd;
                                        $isStart   = $colStr === $taskStart;
                                        $isEnd     = $colStr === $taskEnd;
                                        $isToday   = $colStr === $todayStr;
                                        $dow       = (int) $col->format('w');
                                        $isWkd     = in_array($dow, $weekendDays);

                                        if ($isInRange) {
                                            $barShape = match(true) {
                                                $isStart && $isEnd => 'tl-bar-single',
                                                $isStart           => 'tl-bar-start',
                                                $isEnd             => 'tl-bar-end',
                                                default            => 'tl-bar-mid',
                                            };
                                        }
                                    @endphp

                                    <td class="tl-cell
                                        {{ $isToday ? 'today-col' : '' }}
                                        {{ !$isToday && $isWkd ? 'weekend-col' : '' }}">
                                        @if ($isInRange)
                                            <div
                                                class="tl-bar {{ $barShape }}"
                                                data-title="{{ $task->title }}"
                                                data-start="{{ $task->start_date->format('d M Y') }}"
                                                data-end="{{ $task->due_date->format('d M Y') }}"
                                                data-duration="{{ $duration }}"
                                                data-project="{{ $task->project->name ?? '-' }}"
                                            >
                                                @if ($isStart) {{ Str::limit($task->title, 10) }} @endif
                                            </div>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @endif
            </div>
        </div>

    </div>

    {{-- Hover Modal --}}
    <div class="tl-modal" id="tlModal">
        <div class="tl-modal-card">
            <div class="tl-modal-header">
                <div class="tl-modal-title" id="tlModalTitle"></div>
                <div class="tl-modal-project" id="tlModalProject">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="3" width="20" height="18" rx="2"/>
                        <line x1="8" y1="9" x2="16" y2="9"/>
                        <line x1="8" y1="13" x2="12" y2="13"/>
                    </svg>
                    <span></span>
                </div>
            </div>
            <div class="tl-modal-body">
                <div class="tl-modal-row">
                    <svg class="tl-modal-icon" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.3">
                        <rect x="1.5" y="2.5" width="11" height="10" rx="1.5"/>
                        <path d="M4.5 1v2.5M9.5 1v2.5M1.5 6h11"/>
                    </svg>
                    <span class="tl-modal-label">Start</span>
                    <span class="tl-modal-value" id="tlModalStart"></span>
                </div>
                <div class="tl-modal-row">
                    <svg class="tl-modal-icon" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.3">
                        <rect x="1.5" y="2.5" width="11" height="10" rx="1.5"/>
                        <path d="M4.5 1v2.5M9.5 1v2.5M1.5 6h11"/>
                        <path d="M4.5 9.5l2 2L10 8" stroke="currentColor" stroke-width="1.3"/>
                    </svg>
                    <span class="tl-modal-label">Due</span>
                    <span class="tl-modal-value" id="tlModalEnd"></span>
                </div>
            </div>
            <div class="tl-modal-footer">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2">
                    <circle cx="6" cy="6" r="4.5"/>
                    <path d="M6 3.5v3l1.5 1"/>
                </svg>
                <span>Duration:</span>
                <span class="tl-modal-duration" id="tlModalDuration"></span>
                <span>days</span>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    (function () {
    const modal = document.getElementById('tlModal');
    const mTitle = document.getElementById('tlModalTitle');
    const mProject = document.getElementById('tlModalProject');
    const mStart = document.getElementById('tlModalStart');
    const mEnd = document.getElementById('tlModalEnd');
    const mDuration = document.getElementById('tlModalDuration');
    const mProjectSpan = mProject ? mProject.querySelector('span') : null;

    let hideTimer = null;
    let currentBar = null;
    let isModalVisible = false;

    function positionModal(bar, e) {
        if (!modal) return;
        
        const vw = window.innerWidth, vh = window.innerHeight;
        const modalWidth = 300, modalHeight = 220;
        
        let x = e.clientX + 16;
        let y = e.clientY + 16;
        
        if (x + modalWidth > vw - 8) {
            x = e.clientX - modalWidth - 16;
        }
        if (y + modalHeight > vh - 8) {
            y = e.clientY - modalHeight - 16;
        }
        
        modal.style.left = Math.max(8, x) + 'px';
        modal.style.top = Math.max(8, y) + 'px';
    }

    function showModal(bar, e) {
        if (!modal || !mTitle || !mProjectSpan) return;
        
        if (currentBar === bar) {
            positionModal(bar, e);
            return;
        }
        
        if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }
        
        currentBar = bar;
        
        const d = bar.dataset;
        mTitle.textContent = d.title || '-';
        mProjectSpan.textContent = d.project && d.project !== '-' ? d.project : 'No Project';
        mStart.textContent = d.start || '-';
        mEnd.textContent = d.end || '-';
        mDuration.textContent = d.duration || '0';
        
        positionModal(bar, e);
        modal.classList.add('visible');
        isModalVisible = true;
    }

    function hideModal() {
        if (hideTimer) {
            clearTimeout(hideTimer);
        }
        
        hideTimer = setTimeout(() => {
            if (modal) {
                modal.classList.remove('visible');
                currentBar = null;
                isModalVisible = false;
            }
            hideTimer = null;
        }, 150);
    }

    function isBarElement(target) {
        return target.closest('.tl-bar');
    }

    // Event listeners untuk hover dengan debounce
    let hoverTimeout = null;
    
    document.addEventListener('mouseover', function(e) {
        const bar = e.target.closest('.tl-bar');
        
        if (bar) {
            // Clear any pending hide
            if (hideTimer) {
                clearTimeout(hideTimer);
                hideTimer = null;
            }
            
            // Clear hover timeout
            if (hoverTimeout) {
                clearTimeout(hoverTimeout);
            }
            
            // Small delay to prevent flickering
            hoverTimeout = setTimeout(() => {
                showModal(bar, e);
                hoverTimeout = null;
            }, 50);
        }
    });
    
    document.addEventListener('mousemove', function(e) {
        if (!isModalVisible) return;
        
        const bar = e.target.closest('.tl-bar');
        
        if (bar && bar === currentBar) {
            // Still hovering over same bar, reposition modal
            positionModal(bar, e);
            
            // Clear hide timer
            if (hideTimer) {
                clearTimeout(hideTimer);
                hideTimer = null;
            }
        } else if (!bar) {
            // Moved away from any bar
            hideModal();
        }
    });
    
    document.addEventListener('mouseout', function(e) {
        const bar = e.target.closest('.tl-bar');
        if (bar && bar === currentBar) {
            hideModal();
        }
    });

    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        if (hideTimer) {
            clearTimeout(hideTimer);
        }
        if (hoverTimeout) {
            clearTimeout(hoverTimeout);
        }
    });

    // Optional: Add touch support for mobile
    if ('ontouchstart' in window) {
        let touchTimer = null;
        
        document.addEventListener('touchstart', function(e) {
            const bar = e.target.closest('.tl-bar');
            if (bar) {
                e.preventDefault();
                
                if (touchTimer) {
                    clearTimeout(touchTimer);
                }
                
                touchTimer = setTimeout(() => {
                    showModal(bar, e.touches[0]);
                    touchTimer = null;
                }, 300);
            }
        });
        
        document.addEventListener('touchend', function(e) {
            if (touchTimer) {
                clearTimeout(touchTimer);
                touchTimer = null;
            }
            hideModal();
        });
    }
})();

// ─────────────────────────────────────────────────────────
// FUNGSI REFRESH TIMELINE (untuk update setelah create task)
// ─────────────────────────────────────────────────────────

function refreshTimeline() {
    // Get current filters
    const urlParams = new URLSearchParams(window.location.search);
    const mode = urlParams.get('mode') || 'weekly';
    const projectId = urlParams.get('project_id') || '';
    
    // Show loading indicator
    const timelineContainer = document.querySelector('.tl-scroll');
    if (timelineContainer) {
        timelineContainer.style.opacity = '0.5';
        timelineContainer.style.transition = 'opacity 0.2s';
    }
    
    // Fetch updated data
    fetch(`/api/timeline/data?mode=${mode}&project_id=${projectId}`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            updateTimelineUI(data);
            showNotification('success', 'Timeline updated');
        } else {
            throw new Error(data.message || 'Failed to update timeline');
        }
    })
    .catch(error => {
        console.error('Error refreshing timeline:', error);
        showNotification('error', 'Failed to update timeline');
    })
    .finally(() => {
        if (timelineContainer) {
            timelineContainer.style.opacity = '1';
        }
    });
}

function updateTimelineUI(data) {
    const tasks = data.tasks;
    const dateCols = data.dateCols;
    const mode = data.mode;
    
    // Update table body
    const tbody = document.querySelector('.tl-table tbody');
    if (!tbody) return;
    
    if (!tasks || tasks.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="${dateCols.length + 1}" style="text-align: center; padding: 48px;">
                    <div class="tl-empty">
                        <span class="tl-empty-icon">📋</span>
                        <p>Belum ada task dengan start_date dan due_date.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    tasks.forEach((task, idx) => {
        const taskStart = task.start_date;
        const taskEnd = task.due_date;
        const duration = task.duration || 1;
        
        html += `
            <tr>
                <td class="tl-task-name" title="${escapeHtml(task.title)}">
                    <div class="tl-task-name-inner">
                        <span class="tl-row-num">${idx + 1}</span>
                        <span>${escapeHtml(task.title.length > 26 ? task.title.substring(0, 26) + '...' : task.title)}</span>
                    </div>
                </td>
        `;
        
        // Generate date cells
        dateCols.forEach(col => {
            const colStr = col;
            const isInRange = colStr >= taskStart && colStr <= taskEnd;
            const isStart = colStr === taskStart;
            const isEnd = colStr === taskEnd;
            const isToday = colStr === new Date().toISOString().split('T')[0];
            
            let barHtml = '';
            if (isInRange) {
                let barShape = 'tl-bar-mid';
                if (isStart && isEnd) barShape = 'tl-bar-single';
                else if (isStart) barShape = 'tl-bar-start';
                else if (isEnd) barShape = 'tl-bar-end';
                
                barHtml = `
                    <div class="tl-bar ${barShape}"
                         data-title="${escapeHtml(task.title)}"
                         data-start="${formatDate(taskStart)}"
                         data-end="${formatDate(taskEnd)}"
                         data-duration="${duration}"
                         data-project="${escapeHtml(task.project_name || '-')}">
                        ${isStart ? escapeHtml(task.title.substring(0, 10)) : ''}
                    </div>
                `;
            }
            
            html += `
                <td class="tl-cell ${isToday ? 'today-col' : ''}">
                    ${barHtml}
                </td>
            `;
        });
        
        html += `</tr>`;
    });
    
    tbody.innerHTML = html;
    
    // Update month groups if needed (optional)
    updateMonthGroups(dateCols);
}

function updateMonthGroups(dateCols) {
    const monthGroupCells = document.querySelectorAll('.tl-month-group-cell');
    if (monthGroupCells.length === 0) return;
    
    // Group dates by month
    const monthGroups = {};
    dateCols.forEach(date => {
        const monthYear = new Date(date).toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
        monthGroups[monthYear] = (monthGroups[monthYear] || 0) + 1;
    });
    
    // Update month group cells
    let index = 0;
    for (const [month, span] of Object.entries(monthGroups)) {
        if (monthGroupCells[index]) {
            monthGroupCells[index].colSpan = span;
            const innerDiv = monthGroupCells[index].querySelector('.tl-month-group-inner');
            if (innerDiv) {
                innerDiv.textContent = month;
            }
        }
        index++;
    }
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function showNotification(type, message) {
    // Remove existing notification
    const existing = document.querySelector('.timeline-notification');
    if (existing) existing.remove();
    
    const notification = document.createElement('div');
    notification.className = `timeline-notification ${type === 'success' ? 'ntf-success' : 'ntf-error'}`;
    notification.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        z-index: 10000;
        animation: slideIn 0.3s ease;
        ${type === 'success' 
            ? 'background: #10B981; color: white;' 
            : 'background: #EF4444; color: white;'}
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    `;
    notification.innerHTML = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.25s ease forwards';
        setTimeout(() => notification.remove(), 250);
    }, 3000);
}

// Listen for task creation events from table view
window.addEventListener('task-created', function(e) {
    console.log('Task created, refreshing timeline...', e.detail);
    refreshTimeline();
});

// Listen for task updates
window.addEventListener('task-updated', function(e) {
    console.log('Task updated, refreshing timeline...', e.detail);
    refreshTimeline();
});

// Listen for project filter changes
window.addEventListener('project-filter-changed', function() {
    refreshTimeline();
});

// Initial load - ensure modal is hidden on page load
document.addEventListener('DOMContentLoaded', function() {
    if (modal) {
        modal.classList.remove('visible');
    }
    
    // Add CSS for animations if not present
    if (!document.querySelector('#timeline-animations')) {
        const style = document.createElement('style');
        style.id = 'timeline-animations';
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
});
</script>
@endpush