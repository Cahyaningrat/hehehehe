<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CalendarController extends Controller
{
    private function workspaceId(): ?int
    {
        /** @var User $user */
        $user = Auth::user();
        return $user->current_workspace_id
            ?? optional($user->workspaces()->first())->id;
    }

    public function index(Request $request)
    {
        $wsId = $this->workspaceId();
        $view = $request->get('view', 'month'); // 'month' | 'week'

        // ── Month view ───────────────────────────────────────────────────
        if ($view === 'month') {
            $year  = (int) $request->get('year',  now()->year);
            $month = (int) $request->get('month', now()->month);

            $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $endOfMonth   = Carbon::createFromDate($year, $month, 1)->endOfMonth();

            $tasks = Task::where('workspace_id', $wsId)
                ->whereNull('archived_at')
                ->whereNotNull('due_date')
                ->whereBetween('due_date', [$startOfMonth, $endOfMonth])
                ->with(['priority'])
                ->orderBy('due_date')
                ->get();

            // Group tasks by day-of-month: ['1' => [...], '16' => [...], ...]
            $tasksByDay = $tasks->groupBy(fn($t) => $t->due_date->day);

            // Build calendar grid: weeks array of 7 days
            $firstDow   = $startOfMonth->dayOfWeek; // 0=Sun
            $daysInMonth= $startOfMonth->daysInMonth;

            $grid = [];
            $day  = 1;
            for ($week = 0; $week < 6; $week++) {
                $weekRow = [];
                for ($dow = 0; $dow < 7; $dow++) {
                    $cellIndex = $week * 7 + $dow;
                    if ($cellIndex < $firstDow || $day > $daysInMonth) {
                        $weekRow[] = null;
                    } else {
                        $weekRow[] = $day++;
                    }
                }
                $grid[] = $weekRow;
                if ($day > $daysInMonth) break;
            }

            $currentMonthLabel = $startOfMonth->format('F Y');
            $today             = now()->day;
            $isCurrentMonth    = (now()->year === $year && now()->month === $month);

            // Prev / next month links
            $prevMonth = $startOfMonth->copy()->subMonth();
            $nextMonth = $startOfMonth->copy()->addMonth();

            return view('calendar.index', compact(
                'view', 'grid', 'tasksByDay',
                'currentMonthLabel', 'today', 'isCurrentMonth',
                'prevMonth', 'nextMonth',
                'year', 'month'
            ));
        }

        // ── Week view ─────────────────────────────────────────────────────
        $weekOffset = (int) $request->get('offset', 0); // +/- minggu dari sekarang
        $startOfWeek = now()->startOfWeek(Carbon::SUNDAY)->addWeeks($weekOffset);
        $endOfWeek   = $startOfWeek->copy()->endOfWeek(Carbon::SATURDAY);

        $tasks = Task::where('workspace_id', $wsId)
            ->whereNull('archived_at')
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [$startOfWeek, $endOfWeek])
            ->with(['priority'])
            ->orderBy('due_date')
            ->get();

        // Group tasks by date string: ['2026-03-24' => [...], ...]
        $tasksByDate = $tasks->groupBy(fn($t) => $t->due_date->toDateString());

        // 7 days of the week
        $weekDays = collect(range(0, 6))->map(
            fn($i) => $startOfWeek->copy()->addDays($i)
        );

        $weekLabel = 'Week of ' . $startOfWeek->format('M j');

        $prevOffset = $weekOffset - 1;
        $nextOffset = $weekOffset + 1;

        return view('calendar.index', compact(
            'view', 'weekDays', 'tasksByDate',
            'weekLabel', 'prevOffset', 'nextOffset',
            'weekOffset'
        ));
    }
}