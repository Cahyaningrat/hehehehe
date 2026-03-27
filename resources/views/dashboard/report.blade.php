@extends('layouts.app')
@section('title', 'Reports')

@push('styles')
    @include('components.dashboard.styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ── Reset ──────────────────────────────────────────────── */
        .rp *, .rp *::before, .rp *::after { box-sizing: border-box; }

        /* ── Root ───────────────────────────────────────────────── */
        .rp {
            font-family: 'Inter', sans-serif;
            background: #F4F5F7;
            color: #111827;
            font-size: 13px;
            line-height: 1.5;
        }

        /* ── Header ─────────────────────────────────────────────── */
        .rp-header {
            background: #fff;
            border-bottom: 1px solid #E5E7EB;
            padding: 20px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .rp-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            letter-spacing: -0.015em;
            margin: 0 0 2px;
        }
        .rp-subtitle {
            font-size: 12px;
            color: #6B7280;
            margin: 0;
        }

        /* ── Toolbar ────────────────────────────────────────────── */
        .rp-toolbar {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Custom Period Dropdown */
        .custom-period-dropdown {
            position: relative;
            display: inline-block;
        }
        
        .period-trigger {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: #fff;
            border: 1px solid #D1D5DB;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            transition: all 0.15s;
            font-family: 'Inter', sans-serif;
        }
        
        .period-trigger:hover {
            border-color: #6366F1;
            background: #F9FAFB;
        }
        
        .period-trigger .chevron {
            width: 10px;
            height: 10px;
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
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            min-width: 140px;
            z-index: 100;
            display: none;
            overflow: hidden;
            animation: dropdownFadeIn 0.15s ease;
        }
        
        .period-dropdown-menu.open {
            display: block;
        }
        
        .period-item {
            padding: 8px 14px;
            font-size: 12px;
            cursor: pointer;
            transition: background 0.15s;
            color: #6B7280;
        }
        
        .period-item:hover {
            background: #F3F4F6;
            color: #111827;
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

        /* ── Body ───────────────────────────────────────────────── */
        .rp-body {
            padding: 20px 28px 28px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* ── Section label ──────────────────────────────────────── */
        .rp-section-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9CA3AF;
            margin-bottom: -4px;
        }

        /* ── Metric Cards ───────────────────────────────────────── */
        .rp-metrics-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .rp-metric-card {
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            padding: 16px 18px 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .rp-metric-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .rp-metric-label {
            font-size: 11px;
            font-weight: 500;
            color: #6B7280;
        }
        .rp-badge {
            font-size: 10px;
            font-weight: 500;
            padding: 2px 6px;
            border-radius: 4px;
        }
        .badge-blue  { background: #EFF6FF; color: #1D4ED8; }
        .badge-green { background: #F0FDF4; color: #15803D; }
        .badge-amber { background: #FFFBEB; color: #B45309; }

        .rp-metric-value {
            font-size: 26px;
            font-weight: 600;
            color: #111827;
            letter-spacing: -0.02em;
            line-height: 1;
        }
        .rp-metric-value span {
            font-size: 13px;
            font-weight: 400;
            color: #9CA3AF;
            margin-left: 3px;
        }

        .rp-progress-track {
            height: 3px;
            background: #F3F4F6;
            border-radius: 99px;
            overflow: hidden;
        }
        .rp-progress-fill { height: 100%; border-radius: 99px; }
        .pf-blue  { background: #2563EB; }
        .pf-green { background: #16A34A; }
        .pf-amber { background: #D97706; }

        /* ── Two-col ────────────────────────────────────────────── */
        .rp-two-col {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        /* ── Panel ──────────────────────────────────────────────── */
        .rp-panel {
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            overflow: hidden;
        }
        .rp-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px 10px;
            border-bottom: 1px solid #F3F4F6;
        }
        .rp-panel-title { font-size: 12px; font-weight: 600; color: #374151; }

        /* Legend */
        .rp-legend { display: flex; gap: 12px; }
        .rp-leg { display: flex; align-items: center; gap: 5px; font-size: 11px; color: #6B7280; }
        .rp-leg-sq { width: 8px; height: 8px; border-radius: 2px; flex-shrink: 0; }

        /* Chart */
        .rp-chart-wrap { 
            padding: 12px 14px 10px; 
            height: 172px; 
            position: relative; 
            min-height: 160px;
        }
        .rp-chart-wrap canvas { 
            display: block;
            width: 100% !important;
            height: 100% !important;
            max-height: 150px;
        }
        
        /* Debug info */
        .debug-info {
            background: #f8f9fa;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 16px;
            font-size: 12px;
            font-family: monospace;
            display: none;
        }
        .debug-info.show {
            display: block;
        }

        /* ── Recurring ──────────────────────────────────────────── */
        .rp-recurring-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .rp-rec-item {
            padding: 18px 20px;
            border-right: 1px solid #F3F4F6;
        }
        .rp-rec-item:last-child { border-right: none; }

        .rp-rec-label {
            font-size: 11px;
            font-weight: 500;
            color: #6B7280;
            margin-bottom: 6px;
        }
        .rp-rec-value {
            font-size: 28px;
            font-weight: 600;
            letter-spacing: -0.02em;
            line-height: 1;
        }
        .rv-blue  { color: #2563EB; }
        .rv-green { color: #16A34A; }
        .rv-amber { color: #D97706; }

        .rp-rec-sub {
            font-size: 11px;
            color: #9CA3AF;
            margin-top: 4px;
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

<div class="rp">

    {{-- Debug Info (tampilkan jika tidak ada data) --}}
    @if(collect($members)->isEmpty())
    <div class="debug-info show" style="margin: 16px 28px 0 28px; background: #fffbeb; border-color: #fcd34d;">
        <strong>⚠️ Debug: No member data found</strong><br>
        Make sure there are members with tasks in the selected period.
    </div>
    @endif

    {{-- ── Header ─────────────────────────────────────── --}}
    <div class="rp-header">
        <div>
            <h1 class="rp-title">Reports</h1>
            <p class="rp-subtitle">Performance analytics &amp; evaluation</p>
        </div>
        <div class="rp-toolbar">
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

    {{-- ── Body ────────────────────────────────────────── --}}
    <div class="rp-body">

        <p class="rp-section-label">Key metrics</p>

        {{-- ── Metric Cards ─────────────────────────────── --}}
        <div class="rp-metrics-grid">

            {{-- Completion Rate --}}
            <div class="rp-metric-card">
                <div class="rp-metric-top">
                    <span class="rp-metric-label">Completion Rate</span>
                    <span class="rp-badge badge-blue">Rate</span>
                </div>
                <div class="rp-metric-value">
                    {{ $completionRate }}<span>%</span>
                </div>
                <div class="rp-progress-track">
                    <div class="rp-progress-fill pf-blue" style="width:{{ $completionRate }}%"></div>
                </div>
            </div>

            {{-- On-time Rate --}}
            <div class="rp-metric-card">
                <div class="rp-metric-top">
                    <span class="rp-metric-label">On-time Rate</span>
                    <span class="rp-badge badge-green">Rate</span>
                </div>
                <div class="rp-metric-value">
                    {{ $onTimeRate }}<span>%</span>
                </div>
                <div class="rp-progress-track">
                    <div class="rp-progress-fill pf-green" style="width:{{ $onTimeRate }}%"></div>
                </div>
            </div>

            {{-- Avg. Completion Time --}}
            <div class="rp-metric-card">
                <div class="rp-metric-top">
                    <span class="rp-metric-label">Avg. Completion Time</span>
                    <span class="rp-badge badge-amber">Avg</span>
                </div>
                <div class="rp-metric-value">
                    {{ $avgCompletionDays > 0 ? $avgCompletionDays : '—' }}
                    @if($avgCompletionDays > 0)
                        <span>days</span>
                    @endif
                </div>
                <div class="rp-progress-track">
                    <div class="rp-progress-fill pf-amber"
                         style="width:{{ min($avgCompletionDays * 10, 100) }}%"></div>
                </div>
            </div>

        </div>{{-- end metrics --}}

        <p class="rp-section-label">Trends</p>

        {{-- ── Charts Row ───────────────────────────────── --}}
        <div class="rp-two-col">

            {{-- Productivity Trend --}}
            <div class="rp-panel">
                <div class="rp-panel-head">
                    <span class="rp-panel-title">Productivity trend</span>
                </div>
                <div class="rp-chart-wrap">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            {{-- Member Performance --}}
            <div class="rp-panel">
                <div class="rp-panel-head">
                    <span class="rp-panel-title">Member performance</span>
                    <div class="rp-legend">
                        <span class="rp-leg">
                            <span class="rp-leg-sq" style="background:#BFDBFE;"></span>Total
                        </span>
                        <span class="rp-leg">
                            <span class="rp-leg-sq" style="background:#2563EB;"></span>Completed
                        </span>
                    </div>
                </div>
                <div class="rp-chart-wrap">
                    <canvas id="memberChart"></canvas>
                </div>
            </div>

        </div>{{-- end charts row --}}

        <p class="rp-section-label">Recurring tasks</p>

        {{-- ── Recurring Task Performance ──────────────── --}}
        <div class="rp-panel">
            <div class="rp-panel-head">
                <span class="rp-panel-title">Recurring task performance</span>
            </div>
            <div class="rp-recurring-grid">
                <div class="rp-rec-item">
                    <div class="rp-rec-label">Total recurring</div>
                    <div class="rp-rec-value rv-blue">{{ $totalRecurring }}</div>
                    <div class="rp-rec-sub">tasks scheduled</div>
                </div>
                <div class="rp-rec-item">
                    <div class="rp-rec-label">Completed on time</div>
                    <div class="rp-rec-value rv-green">{{ $completedRecurring }}</div>
                    @if($totalRecurring > 0)
                    <div class="rp-rec-sub">{{ round($completedRecurring / $totalRecurring * 100) }}% of total</div>
                    @endif
                </div>
                <div class="rp-rec-item">
                    <div class="rp-rec-label">Pending</div>
                    <div class="rp-rec-value rv-amber">{{ $pendingRecurring }}</div>
                    @if($totalRecurring > 0)
                    <div class="rp-rec-sub">{{ round($pendingRecurring / $totalRecurring * 100) }}% of total</div>
                    @endif
                </div>
            </div>
        </div>

    </div>{{-- end body --}}

</div>{{-- end .rp --}}

@endsection

@push('scripts')
{{-- Data bridge dengan data yang dipastikan tidak kosong --}}
<div id="chart-data"
     data-trend-labels='@json(collect($weeks)->pluck("label")->values())'
     data-trend-values='@json(collect($weeks)->pluck("value")->values())'
     data-member-labels='@json(collect($members)->pluck("name")->values())'
     data-member-total='@json(collect($members)->pluck("total")->values())'
     data-member-completed='@json(collect($members)->pluck("completed")->values())'
     data-member-count='{{ collect($members)->count() }}'
     hidden></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
let activePeriodDropdown = null;
let memberChart = null;
let trendChart = null;

function togglePeriodDropdown() {
    const menu = document.getElementById('period-dropdown-menu');
    const trigger = document.querySelector('.period-trigger');
    
    if (activePeriodDropdown === menu) {
        menu.classList.remove('open');
        trigger.classList.remove('open');
        activePeriodDropdown = null;
    } else {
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
        
        document.querySelectorAll('.period-item').forEach(i => i.classList.remove('active'));
        this.classList.add('active');
        
        document.getElementById('selected-period-label').textContent = label;
        
        const menu = document.getElementById('period-dropdown-menu');
        const trigger = document.querySelector('.period-trigger');
        menu.classList.remove('open');
        trigger.classList.remove('open');
        activePeriodDropdown = null;
        
        const url = new URL(window.location.href);
        url.searchParams.set('period', value);
        window.location.href = url.toString();
    });
});

function exportReport() {
    alert('Export feature coming soon!');
}

document.addEventListener('DOMContentLoaded', function () {
    const cd = document.getElementById('chart-data').dataset;
    
    // Parse data dengan fallback jika kosong
    let trendLabels = [];
    let trendData = [];
    let memberLabels = [];
    let memberTotal = [];
    let memberCompleted = [];
    let memberCount = parseInt(cd.memberCount || '0');
    
    try {
        trendLabels = JSON.parse(cd.trendLabels || '[]');
        trendData = JSON.parse(cd.trendValues || '[]');
        memberLabels = JSON.parse(cd.memberLabels || '[]');
        memberTotal = JSON.parse(cd.memberTotal || '[]');
        memberCompleted = JSON.parse(cd.memberCompleted || '[]');
    } catch (e) {
        console.error('Error parsing chart data:', e);
    }
    
    // Debug: log data untuk memastikan ada isinya
    console.log('Member Count:', memberCount);
    console.log('Member Labels:', memberLabels);
    console.log('Member Total:', memberTotal);
    console.log('Member Completed:', memberCompleted);
    
    const font = { family: 'Inter, sans-serif', size: 10 };
    const grid = '#F3F4F6';
    const tick = '#9CA3AF';
    const tip  = {
        backgroundColor : '#1F2937',
        borderColor     : '#374151',
        borderWidth     : 1,
        padding         : 8,
        titleColor      : '#F9FAFB',
        bodyColor       : '#D1D5DB',
        titleFont       : font,
        bodyFont        : font,
        cornerRadius    : 4,
    };

    // Productivity Trend
    const trendCanvas = document.getElementById('trendChart');
    if (trendCanvas && trendLabels.length > 0) {
        if (trendChart) trendChart.destroy();
        
        trendChart = new Chart(trendCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [{
                    data                 : trendData,
                    borderColor          : '#2563EB',
                    backgroundColor      : 'rgba(37,99,235,0.05)',
                    borderWidth          : 1.5,
                    pointRadius          : 2.5,
                    pointBackgroundColor : '#2563EB',
                    pointBorderColor     : '#fff',
                    pointBorderWidth     : 1.5,
                    fill                 : true,
                    tension              : 0.4,
                }]
            },
            options: {
                responsive          : true,
                maintainAspectRatio : false,
                plugins : { legend: { display: false }, tooltip: tip },
                scales  : {
                    x : { grid: { display: false }, ticks: { font, color: tick }, border: { display: false } },
                    y : {
                        beginAtZero : true,
                        grid        : { color: grid },
                        ticks       : { font, color: tick, stepSize: 2, callback: function(v) { 
                            return Number.isInteger(v) ? v : ''; 
                        } },
                        border      : { display: false },
                    }
                }
            }
        });
    } else if (trendCanvas) {
        console.log('Trend chart: No data available');
    }

    // Member Performance - Bar Chart
    const memberCanvas = document.getElementById('memberChart');
    if (memberCanvas && memberLabels.length > 0) {
        if (memberChart) memberChart.destroy();
        
        // Pastikan semua nilai adalah angka
        const totalData = memberTotal.map(v => typeof v === 'number' ? v : parseInt(v) || 0);
        const completedData = memberCompleted.map(v => typeof v === 'number' ? v : parseInt(v) || 0);
        
        console.log('Processed Total Data:', totalData);
        console.log('Processed Completed Data:', completedData);
        
        memberChart = new Chart(memberCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: memberLabels,
                datasets: [
                    {
                        label: 'Total Tasks',
                        data: totalData,
                        backgroundColor: '#BFDBFE',
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7,
                    },
                    {
                        label: 'Completed Tasks',
                        data: completedData,
                        backgroundColor: '#2563EB',
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { 
                        display: true,
                        position: 'top',
                        labels: {
                            font: { family: 'Inter, sans-serif', size: 10 },
                            boxWidth: 10,
                            boxHeight: 10,
                            usePointStyle: true,
                            pointStyle: 'rectRounded',
                        }
                    }, 
                    tooltip: {
                        ...tip,
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.raw} tasks`;
                            }
                        }
                    }
                },
                scales: {
                    x: { 
                        grid: { display: false }, 
                        ticks: { font, color: tick, maxRotation: 45, minRotation: 45 },
                        border: { display: false } 
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: grid },
                        ticks: { font, color: tick, stepSize: 1, callback: function(v) { 
                            return Number.isInteger(v) ? v : ''; 
                        } },
                        border: { display: false },
                        title: {
                            display: true,
                            text: 'Number of Tasks',
                            font: { family: 'Inter, sans-serif', size: 10 },
                            color: '#9CA3AF'
                        }
                    }
                }
            }
        });
        
        // Force refresh canvas
        setTimeout(() => {
            if (memberChart) memberChart.update();
        }, 100);
        
    } else if (memberCanvas) {
        console.log('Member chart: No data available. Labels:', memberLabels);
        // Tampilkan pesan jika tidak ada data
        const ctx = memberCanvas.getContext('2d');
        ctx.clearRect(0, 0, memberCanvas.width, memberCanvas.height);
        ctx.font = '12px Inter, sans-serif';
        ctx.fillStyle = '#9CA3AF';
        ctx.textAlign = 'center';
        ctx.fillText('No member data available for this period', memberCanvas.width / 2, memberCanvas.height / 2);
    }
    
    // Resize handler untuk menjaga chart tetap responsif
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            if (trendChart) trendChart.resize();
            if (memberChart) memberChart.resize();
        }, 200);
    });
});
</script>
@endpush