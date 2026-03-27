<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TimelineController extends Controller
{
public function timeline(Request $request)
{
    $mode   = $request->get('mode', 'weekly');   // 'weekly' | 'monthly'
    $offset = (int) $request->get('offset', 0);  // negatif = mundur, positif = maju

    $today = now()->startOfDay();

    if ($mode === 'monthly') {
        // Start dari hari pertama bulan ini + offset bulan
        $startDate = $today->copy()->startOfMonth()->addMonths($offset);
        $endDate   = $startDate->copy()->endOfMonth();
        $rangeLabel = $startDate->format('F Y');
    } else {
        // Weekly: mulai dari Senin minggu ini + offset minggu (tampilkan 4 minggu)
        $startDate = $today->copy()->startOfWeek()->addWeeks($offset - 1); // 1 minggu sebelum
        $endDate   = $startDate->copy()->addDays(27); // 28 hari total
        $rangeLabel = $startDate->month === $endDate->month
            ? $startDate->format('F Y')
            : $startDate->format('M') . ' – ' . $endDate->format('M Y');
    }

    // Buat kolom tanggal
    $dateCols = collect();
    $cursor   = $startDate->copy();
    while ($cursor->lte($endDate)) {
        $dateCols->push($cursor->copy());
        $cursor->addDay();
    }

    // Ambil task yang start_date atau due_date masuk ke rentang
    $tasks = Task::with(['project', 'priority', 'assignees'])
        ->whereNotNull('start_date')
        ->whereNotNull('due_date')
        ->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
              ->orWhereBetween('due_date',  [$startDate, $endDate])
              ->orWhere(function ($q2) use ($startDate, $endDate) {
                  // Task yang span melewati seluruh range
                  $q2->where('start_date', '<=', $startDate)
                     ->where('due_date',   '>=', $endDate);
              });
        })
        ->orderBy('start_date')
        ->get();

    return view('tasks.timeline', compact(
        'tasks', 'dateCols', 'mode', 'offset', 'rangeLabel'
    ));
}
}
