@extends('layouts.app')
@section('title', 'Overview')

@push('styles')
    @include('components.dashboard.styles')
    <style>
        /* Custom Dropdown Styles */
        .custom-period-dropdown {
            position: relative;
            display: inline-block;
        }
        
        .period-trigger {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-1);
            cursor: pointer;
            transition: all 0.15s;
            font-family: 'DM Sans', sans-serif;
        }
        
        .period-trigger:hover {
            border-color: #6366F1;
            background: #F9FAFB;
        }
        
        .period-trigger .chevron {
            width: 12px;
            height: 12px;
            transition: transform 0.2s;
            opacity: 0.6;
        }
        
        .period-trigger.open .chevron {
            transform: rotate(180deg);
        }
        
        .period-dropdown-menu {
            position: absolute;
            top: calc(100% + 4px);
            right: 0;
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            min-width: 160px;
            z-index: 100;
            display: none;
            overflow: hidden;
            animation: dropdownFadeIn 0.15s ease;
        }
        
        .period-dropdown-menu.open {
            display: block;
        }
        
        .period-item {
            padding: 10px 16px;
            font-size: 13px;
            cursor: pointer;
            transition: background 0.15s;
            color: var(--text-2);
        }
        
        .period-item:hover {
            background: #F3F4F6;
            color: var(--text-1);
        }
        
        .period-item.active {
            background: #EEF0FF;
            color: #6366F1;
            font-weight: 500;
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
        
        /* Filter Info Bar */
        .filter-info {
            margin: 0 28px 16px 28px;
            padding: 10px 16px;
            background: #F3F4F6;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .filter-info span {
            font-size: 13px;
            color: #6B7280;
        }
        
        .filter-info strong {
            color: #1F2937;
            margin-left: 8px;
        }
        
        .filter-info a {
            font-size: 12px;
            color: #6366F1;
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 6px;
            transition: background 0.2s;
        }
        
        .filter-info a:hover {
            background: #EEF0FF;
        }
    </style>
@endpush

@section('content')

    {{-- ── Page Header ─────────────────────────────── --}}
    <div class="dash-pg-header">
        <div>
            <h1 class="dash-pg-title">Dashboard</h1>
            <p class="dash-pg-subtitle">Overview of your workspace</p>
        </div>
        <div class="dash-toolbar">
            {{-- Custom Period Dropdown --}}
            <div class="custom-period-dropdown" id="period-dropdown">
                <div class="period-trigger" onclick="togglePeriodDropdown()">
                    <span id="selected-period-label">Last 30 days</span>
                    <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </div>
                <div class="period-dropdown-menu" id="period-dropdown-menu">
                    <div class="period-item" data-value="7" data-label="Last 7 days">Last 7 days</div>
                    <div class="period-item active" data-value="30" data-label="Last 30 days">Last 30 days</div>
                    <div class="period-item" data-value="90" data-label="Last 90 days">Last 90 days</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Body ────────────────────────────────────── --}}
    <div class="dash-pg-body">

        {{-- ── Stat Cards ──────────────────────────── --}}
        <div class="dash-stats-grid">

            <div class="dash-stat-card">
                <div class="dash-stat-top">
                    <span class="dash-stat-label">Total Tasks</span>
                    <div class="dash-stat-icon si-blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
                        </svg>
                    </div>
                </div>
                <div class="dash-stat-num">{{ $totalTasks }}</div>
            </div>

            <div class="dash-stat-card">
                <div class="dash-stat-top">
                    <span class="dash-stat-label">Completed</span>
                    <div class="dash-stat-icon si-teal">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                </div>
                <div class="dash-stat-num">{{ $completedTasks }}</div>
            </div>

            <div class="dash-stat-card">
                <div class="dash-stat-top">
                    <span class="dash-stat-label">Overdue</span>
                    <div class="dash-stat-icon si-red">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                </div>
                <div class="dash-stat-num">{{ $overdueTasks }}</div>
            </div>

            <div class="dash-stat-card">
                <div class="dash-stat-top">
                    <span class="dash-stat-label">Active Projects</span>
                    <div class="dash-stat-icon si-amber">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="dash-stat-num">{{ $activeProjects }}</div>
            </div>

        </div>{{-- end stat grid --}}

        {{-- ── Task Distribution + Recent Activity ─── --}}
        <div class="dash-two-col">

            {{-- Donut Chart --}}
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <span class="dash-panel-title">Task Distribution</span>
                </div>

                @php
                    // Warna per status
                    $colorMap = [
                        'Backlog' => '#9CA3AF',
                        'To Do' => '#3B82F6',
                        'In Progress' => '#2DD4BF',
                        'Review' => '#F59E0B',
                        'Done' => '#10B981',
                    ];
                    
                    $total = array_sum($distribution);
                    $radius = 60; $cx = 80; $cy = 80;
                    $circumference = 2 * M_PI * $radius;
                    $offset = 0;
                    $segments = [];
                    
                    foreach ($distribution as $label => $count) {
                        if ($count == 0) continue;
                        
                        $pct = $total > 0 ? $count / $total : 0;
                        $dash = $pct * $circumference;
                        $gap = $circumference - $dash;
                        $color = $colorMap[$label] ?? '#D1D5DB';
                        
                        $segments[] = [
                            'label' => $label,
                            'count' => $count,
                            'pct' => $pct,
                            'dash' => $dash,
                            'gap' => $gap,
                            'color' => $color,
                            'offset' => $offset
                        ];
                        
                        $offset += $dash;
                    }
                @endphp

                <div class="donut-wrap">
                    <div class="donut-svg-wrap">
                        <svg class="donut-svg" viewBox="0 0 160 160">
                            <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $radius }}"
                                    fill="none" stroke="#F3F4F6" stroke-width="22"/>
                            @foreach ($segments as $seg)
                                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $radius }}"
                                        fill="none"
                                        stroke="{{ $seg['color'] }}"
                                        stroke-width="22"
                                        stroke-dasharray="{{ number_format($seg['dash'],4) }} {{ number_format($seg['gap'],4) }}"
                                        stroke-dashoffset="{{ number_format(-$seg['offset'],4) }}"
                                        stroke-linecap="butt"/>
                            @endforeach
                        </svg>
                    </div>

                    <div class="donut-legend">
                        @forelse ($segments as $seg)
                            <div class="donut-legend-item">
                                <div class="donut-dot" style="background:{{ $seg['color'] }}"></div>
                                {{ $seg['label'] }} ({{ $seg['count'] }})
                            </div>
                        @empty
                            <span class="dash-empty-msg">No task data available</span>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Recent Activity --}}
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <span class="dash-panel-title">Recent Activity</span>
                    <button class="dash-panel-action" aria-label="Expand">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 15l-6-6-6 6"/>
                        </svg>
                    </button>
                </div>

                @php
                    $avatarColors = ['av-c1','av-c2','av-c3','av-c4','av-c5','av-c6'];
                    $actionVerbs  = ['updated', 'moved', 'created', 'assigned', 'completed', 'reviewed'];
                @endphp

                <div class="activity-list">
                    @forelse ($recentActivity as $idx => $task)
                        @php
                            $creator = optional($task->creator);
                            $creatorName = $creator->name ?? 'User';
                            
                            $nameParts = explode(' ', $creatorName);
                            $initials = '';
                            foreach ($nameParts as $part) {
                                if (!empty($part)) {
                                    $initials .= strtoupper(substr($part, 0, 1));
                                }
                            }
                            $initials = substr($initials, 0, 2) ?: 'U';
                            
                            $verb = $actionVerbs[$idx % count($actionVerbs)];
                            $color = $avatarColors[$idx % count($avatarColors)];
                            $statusName = optional($task->status)->name;
                            $updatedAt = $task->updated_at ?? now();
                            $formattedDate = $updatedAt instanceof \Carbon\Carbon 
                                ? $updatedAt->format('M d, g:i A') 
                                : \Carbon\Carbon::parse($updatedAt)->format('M d, g:i A');
                        @endphp
                        <div class="activity-item">
                            <div class="activity-avatar {{ $color }}">{{ $initials }}</div>
                            <div class="activity-body">
                                <div class="activity-text">
                                    <strong>{{ $creatorName }}</strong>
                                    {{ $verb }} &ldquo;{{ Str::limit($task->title ?? 'Untitled', 35) }}&rdquo;
                                    @if($statusName)
                                        to <strong>{{ $statusName }}</strong>
                                    @endif
                                </div>
                                <div class="activity-time">{{ $formattedDate }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="dash-empty-msg">No recent activity.</p>
                    @endforelse
                </div>
            </div>

        </div>{{-- end two-col --}}

        {{-- ── Overdue + Upcoming ──────────────────── --}}
        <div class="dash-two-col" style="margin-bottom:0">

            {{-- Overdue Tasks --}}
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <div class="panel-title-overdue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            <line x1="12" y1="9" x2="12" y2="13"/>
                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                        Overdue Tasks
                    </div>
                    <span class="dash-panel-badge badge-red">{{ $overdueTasks }}</span>
                </div>

                <div class="deadline-list">
                    @forelse ($overdueList as $task)
                        <div class="deadline-row overdue">
                            <div class="deadline-info">
                                <div class="deadline-title">{{ $task->title ?? 'Untitled' }}</div>
                                <div class="deadline-sub">
                                    {{ optional($task->project)->name ?? 'No Project' }}
                                    @if(optional($task->creator)->name)
                                        &bull; {{ $task->creator->name }}
                                    @endif
                                </div>
                            </div>
                            <span class="deadline-date overdue-date">
                                {{ optional($task->due_date)->format('M d') ?? 'No date' }}
                            </span>
                        </div>
                    @empty
                        <p class="dash-empty-msg">No overdue tasks</p>
                    @endforelse
                </div>
            </div>

            {{-- Upcoming Deadlines --}}
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <div class="panel-title-deadline">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        Upcoming Deadlines
                    </div>
                    <span class="dash-panel-badge badge-amber">{{ $upcomingDeadlines->count() }}</span>
                </div>

                <div class="deadline-list">
                    @forelse ($upcomingDeadlines as $task)
                        <div class="deadline-row">
                            <div class="deadline-info">
                                <div class="deadline-title">{{ $task->title ?? 'Untitled' }}</div>
                                <div class="deadline-sub">
                                    {{ optional($task->project)->name ?? 'No Project' }}
                                    @if(optional($task->creator)->name)
                                        &bull; {{ $task->creator->name }}
                                    @endif
                                </div>
                            </div>
                            <span class="deadline-date">
                                {{ optional($task->due_date)->format('M d') ?? 'No date' }}
                            </span>
                        </div>
                    @empty
                        <p class="dash-empty-msg">No upcoming deadlines</p>
                    @endforelse
                </div>
            </div>

        </div>{{-- end two-col --}}

    </div>{{-- end pg-body --}}

@endsection

@push('scripts')
<script>
let activePeriodDropdown = null;

function togglePeriodDropdown() {
    const menu = document.getElementById('period-dropdown-menu');
    const trigger = document.querySelector('.period-trigger');
    
    if (activePeriodDropdown === menu) {
        menu.classList.remove('open');
        trigger.classList.remove('open');
        activePeriodDropdown = null;
    } else {
        // Close any open dropdown
        if (activePeriodDropdown) {
            activePeriodDropdown.classList.remove('open');
            document.querySelector('.period-trigger')?.classList.remove('open');
        }
        menu.classList.add('open');
        trigger.classList.add('open');
        activePeriodDropdown = menu;
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.custom-period-dropdown')) {
        const menu = document.getElementById('period-dropdown-menu');
        const trigger = document.querySelector('.period-trigger');
        if (menu) {
            menu.classList.remove('open');
            trigger?.classList.remove('open');
            activePeriodDropdown = null;
        }
    }
});

// Handle period selection
document.querySelectorAll('.period-item').forEach(item => {
    item.addEventListener('click', function(e) {
        e.stopPropagation();
        
        const value = this.dataset.value;
        const label = this.dataset.label;
        
        // Update active state
        document.querySelectorAll('.period-item').forEach(i => i.classList.remove('active'));
        this.classList.add('active');
        
        // Update trigger label
        document.getElementById('selected-period-label').textContent = label;
        
        // Close dropdown
        const menu = document.getElementById('period-dropdown-menu');
        const trigger = document.querySelector('.period-trigger');
        menu.classList.remove('open');
        trigger.classList.remove('open');
        activePeriodDropdown = null;
        
        // Reload page with period parameter
        const url = new URL(window.location.href);
        url.searchParams.set('period', value);
        window.location.href = url.toString();
    });
});

// Handle expand/collapse buttons
document.addEventListener('DOMContentLoaded', function() {
    const expandButtons = document.querySelectorAll('.dash-panel-action');
    expandButtons.forEach(button => {
        button.addEventListener('click', function() {
            const panel = this.closest('.dash-panel');
            const content = panel.querySelector('.activity-list, .deadline-list');
            if (content) {
                content.classList.toggle('expanded');
            }
        });
    });
});
</script>
@endpush