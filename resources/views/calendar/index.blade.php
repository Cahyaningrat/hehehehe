@extends('layouts.app')
@section('title', 'Calendar')

@push('styles')
<style>
/* ─── Page Header ────────────────────────────── */
.cal-pg-header {
    display: flex; align-items: flex-start;
    justify-content: space-between;
    padding: 26px 28px 0; gap: 12px;
}
.cal-pg-title    { font-size: 21px; font-weight: 600; letter-spacing: -.3px; color: var(--text-1); }
.cal-pg-subtitle { font-size: 12.5px; color: var(--text-3); margin-top: 3px; }

/* ─── View Toggle ────────────────────────────── */
.cal-view-toggle {
    display: flex; gap: 0;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 8px; overflow: hidden;
}
.cal-view-btn {
    padding: 7px 18px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px; font-weight: 500;
    border: none; background: none; cursor: pointer;
    color: var(--text-2);
    transition: background .15s, color .12s;
    text-decoration: none; display: inline-block;
}
.cal-view-btn:hover { background: #F3F4F6; }
.cal-view-btn.active {
    background: var(--accent);
    color: #fff;
}

/* ─── Body ───────────────────────────────────── */
.cal-pg-body { padding: 20px 28px 32px; }

/* ─── Nav Row ────────────────────────────────── */
.cal-nav {
    display: flex; align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}
.cal-nav-label {
    font-size: 16px; font-weight: 600; color: var(--text-1);
}
.cal-nav-btn {
    background: none; border: none; cursor: pointer;
    color: var(--text-3); padding: 5px 8px; border-radius: 6px;
    line-height: 0; transition: background .12s, color .12s;
    text-decoration: none; display: inline-flex; align-items: center;
}
.cal-nav-btn:hover { background: #F3F4F6; color: var(--text-1); }
.cal-nav-btn svg { width: 18px; height: 18px; }

/* ─── Grid Wrapper ───────────────────────────── */
.cal-grid-wrap {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    overflow: hidden;
}

/* ─── Day-of-week Header ─────────────────────── */
.cal-dow-row {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    border-bottom: 1px solid var(--border);
    background: #FAFAFA;
}
.cal-dow-cell {
    padding: 9px 10px;
    text-align: center;
    font-size: 12px; font-weight: 500; color: var(--text-3);
    border-right: 1px solid var(--border);
}
.cal-dow-cell:last-child { border-right: none; }

/* ─── Month Grid ─────────────────────────────── */
.cal-month-grid { display: flex; flex-direction: column; }

.cal-week-row {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    border-bottom: 1px solid var(--border);
}
.cal-week-row:last-child { border-bottom: none; }

.cal-day-cell {
    min-height: 90px;
    padding: 7px 8px;
    border-right: 1px solid var(--border);
    vertical-align: top;
}
.cal-day-cell:last-child { border-right: none; }
.cal-day-cell.empty      { background: #FAFAFA; }

.cal-day-num {
    font-size: 13px; font-weight: 400; color: var(--text-2);
    width: 26px; height: 26px; border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    margin-bottom: 4px;
}
.cal-day-num.today {
    background: var(--accent);
    color: #fff; font-weight: 600;
}

/* ─── Week Grid ──────────────────────────────── */
.cal-week-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
}

.cal-week-day-cell {
    min-height: 350px;
    padding: 10px 8px;
    border-right: 1px solid var(--border);
}
.cal-week-day-cell:last-child { border-right: none; }

.cal-week-day-num {
    font-size: 14px; font-weight: 400; color: var(--text-2);
    margin-bottom: 8px;
}

/* ─── Task Pill ──────────────────────────────── */
.cal-task-pill {
    display: block;
    padding: 3px 8px; border-radius: 99px;
    font-size: 11px; font-weight: 500;
    margin-bottom: 4px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    cursor: pointer;
    transition: opacity .12s;
}
.cal-task-pill:hover { opacity: .85; }

/* Priority colors */
.pill-high   { background: #3B82F6; color: #fff; }
.pill-medium { background: #F59E0B; color: #fff; }
.pill-low    { background: #10B981; color: #fff; }
.pill-none   { background: #8B5CF6; color: #fff; }
</style>
@endpush

@section('content')

    {{-- ── Page Header ───────────────────────────── --}}
    <div class="cal-pg-header">
        <div>
            <h1 class="cal-pg-title">Calendar</h1>
            <p class="cal-pg-subtitle">Visualize tasks by date</p>
        </div>

        {{-- Month / Week Toggle --}}
        <div class="cal-view-toggle">
            <a href="{{ route('calendar.index', array_merge(request()->except('view'), ['view' => 'month'])) }}"
               class="cal-view-btn {{ ($view ?? 'month') === 'month' ? 'active' : '' }}">
                Month
            </a>
            <a href="{{ route('calendar.index', array_merge(request()->except(['view','offset']), ['view' => 'week', 'offset' => 0])) }}"
               class="cal-view-btn {{ ($view ?? '') === 'week' ? 'active' : '' }}">
                Week
            </a>
        </div>
    </div>

    {{-- ── Body ─────────────────────────────────── --}}
    <div class="cal-pg-body">

        @if (($view ?? 'month') === 'month')
        {{-- ════════════════════════════════════════
             MONTH VIEW
        ════════════════════════════════════════ --}}

            {{-- Nav --}}
            <div class="cal-nav">
                <a class="cal-nav-btn"
                   href="{{ route('calendar.index', ['view' => 'month', 'year' => $prevMonth->year, 'month' => $prevMonth->month]) }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M15 18l-6-6 6-6"/>
                    </svg>
                </a>
                <span class="cal-nav-label">{{ $currentMonthLabel }}</span>
                <a class="cal-nav-btn"
                   href="{{ route('calendar.index', ['view' => 'month', 'year' => $nextMonth->year, 'month' => $nextMonth->month]) }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </a>
            </div>

            {{-- Grid --}}
            <div class="cal-grid-wrap">

                {{-- Day-of-week header --}}
                <div class="cal-dow-row">
                    @foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dow)
                        <div class="cal-dow-cell">{{ $dow }}</div>
                    @endforeach
                </div>

                {{-- Weeks --}}
                <div class="cal-month-grid">
                    @foreach ($grid as $weekRow)
                        <div class="cal-week-row">
                            @foreach ($weekRow as $day)
                                <div class="cal-day-cell {{ is_null($day) ? 'empty' : '' }}">
                                    @if (!is_null($day))
                                        <div class="cal-day-num {{ ($isCurrentMonth && $day === $today) ? 'today' : '' }}">
                                            {{ $day }}
                                        </div>

                                        {{-- Tasks on this day --}}
                                        @if (isset($tasksByDay[$day]))
                                            @foreach ($tasksByDay[$day] as $task)
                                                @php
                                                    $pName   = strtolower(optional($task->priority)->name ?? 'none');
                                                    $pClass  = match(true) {
                                                        str_contains($pName, 'high')   => 'pill-high',
                                                        str_contains($pName, 'medium') => 'pill-medium',
                                                        str_contains($pName, 'low')    => 'pill-low',
                                                        default                        => 'pill-none',
                                                    };
                                                @endphp
                                                <span class="cal-task-pill {{ $pClass }}"
                                                      title="{{ $task->title }}">
                                                    {{ Str::limit($task->title, 18) }}
                                                </span>
                                            @endforeach
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

            </div>{{-- end cal-grid-wrap --}}

        @else
        {{-- ════════════════════════════════════════
             WEEK VIEW
        ════════════════════════════════════════ --}}

            {{-- Nav --}}
            <div class="cal-nav">
                <a class="cal-nav-btn"
                   href="{{ route('calendar.index', ['view' => 'week', 'offset' => $prevOffset]) }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M15 18l-6-6 6-6"/>
                    </svg>
                </a>
                <span class="cal-nav-label">{{ $weekLabel }}</span>
                <a class="cal-nav-btn"
                   href="{{ route('calendar.index', ['view' => 'week', 'offset' => $nextOffset]) }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </a>
            </div>

            {{-- Grid --}}
            <div class="cal-grid-wrap">

                {{-- Day-of-week header --}}
                <div class="cal-dow-row">
                    @foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dow)
                        <div class="cal-dow-cell">{{ $dow }}</div>
                    @endforeach
                </div>

                {{-- Week body --}}
                <div class="cal-week-grid">
                    @foreach ($weekDays as $day)
                        @php $dateKey = $day->toDateString(); @endphp
                        <div class="cal-week-day-cell">
                            <div class="cal-week-day-num">{{ $day->day }}</div>

                            {{-- Tasks on this day --}}
                            @if (isset($tasksByDate[$dateKey]))
                                @foreach ($tasksByDate[$dateKey] as $task)
                                    @php
                                        $pName  = strtolower(optional($task->priority)->name ?? 'none');
                                        $pClass = match(true) {
                                            str_contains($pName, 'high')   => 'pill-high',
                                            str_contains($pName, 'medium') => 'pill-medium',
                                            str_contains($pName, 'low')    => 'pill-low',
                                            default                        => 'pill-none',
                                        };
                                    @endphp
                                    <span class="cal-task-pill {{ $pClass }}"
                                          title="{{ $task->title }}">
                                        {{ Str::limit($task->title, 20) }}
                                    </span>
                                @endforeach
                            @endif
                        </div>
                    @endforeach
                </div>

            </div>{{-- end cal-grid-wrap --}}

        @endif

    </div>{{-- end cal-pg-body --}}

@endsection