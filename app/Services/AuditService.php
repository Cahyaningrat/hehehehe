<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class AuditService
{
    /**
     * Log an audit event
     */
    public function log(string $event, $auditable, array $data = []): AuditLog
    {
        return AuditLog::create([
            'user_id' => auth()->id(),
            'event' => $event,
            'auditable_type' => get_class($auditable),
            'auditable_id' => $auditable->id,
            'old_values' => $data['old_values'] ?? null,
            'new_values' => $data['new_values'] ?? null,
            'url' => request()->fullUrl(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'tags' => $data['tags'] ?? []
        ]);
    }

    /**
     * Get audit logs with filters
     */
    public function getAuditLogs(array $filters = []): LengthAwarePaginator
    {
        $query = AuditLog::with('user', 'auditable');

        // Filter by user
        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        // Filter by event
        if (isset($filters['event'])) {
            $query->where('event', $filters['event']);
        }

        // Filter by auditable type
        if (isset($filters['auditable_type'])) {
            $query->where('auditable_type', $filters['auditable_type']);
        }

        // Filter by auditable id
        if (isset($filters['auditable_id'])) {
            $query->where('auditable_id', $filters['auditable_id']);
        }

        // Date range filters
        if (isset($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        // Tag filter
        if (isset($filters['tag'])) {
            $query->whereJsonContains('tags', $filters['tag']);
        }

        // IP filter
        if (isset($filters['ip_address'])) {
            $query->where('ip_address', $filters['ip_address']);
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get audit statistics
     */
    public function getAuditStats(array $filters = []): array
    {
        $query = AuditLog::query();

        if (isset($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        $totalLogs = $query->count();

        // Events breakdown
        $eventsBreakdown = (clone $query)
            ->select('event', DB::raw('count(*) as total'))
            ->groupBy('event')
            ->orderBy('total', 'desc')
            ->get()
            ->mapWithKeys(fn($item) => [$item->event => $item->total]);

        // Users breakdown
        $usersBreakdown = (clone $query)
            ->select('user_id', DB::raw('count(*) as total'))
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get()
            ->map(fn($item) => [
                'user' => $item->user?->name ?? 'System',
                'total' => $item->total
            ]);

        // Daily activity
        $dailyActivity = (clone $query)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->mapWithKeys(fn($item) => [$item->date => $item->total]);

        return [
            'total_logs' => $totalLogs,
            'unique_users' => (clone $query)->distinct('user_id')->count('user_id'),
            'events_breakdown' => $eventsBreakdown,
            'top_users' => $usersBreakdown,
            'daily_activity' => $dailyActivity,
            'average_daily' => $dailyActivity->isNotEmpty() 
                ? round($dailyActivity->avg()) 
                : 0
        ];
    }

    /**
     * Get user activity timeline
     */
    public function getUserActivityTimeline(User $user, int $limit = 50): array
    {
        return AuditLog::where('user_id', $user->id)
            ->with('auditable')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'event' => $log->event,
                    'auditable_type' => class_basename($log->auditable_type),
                    'auditable_id' => $log->auditable_id,
                    'auditable_name' => $log->auditable_name,
                    'time' => $log->created_at->diffForHumans(),
                    'timestamp' => $log->created_at->toDateTimeString(),
                    'ip' => $log->ip_address,
                    'changes' => $log->changes
                ];
            })
            ->toArray();
    }

    /**
     * Get entity history
     */
    public function getEntityHistory($entity): array
    {
        return AuditLog::where('auditable_type', get_class($entity))
            ->where('auditable_id', $entity->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'event' => $log->event,
                    'user' => $log->user?->name ?? 'System',
                    'time' => $log->created_at->diffForHumans(),
                    'timestamp' => $log->created_at->toDateTimeString(),
                    'ip' => $log->ip_address,
                    'changes' => $log->changes,
                    'has_changes' => $log->has_changes
                ];
            })
            ->toArray();
    }

    /**
     * Export audit logs
     */
    public function exportAuditLogs(array $filters = []): string
    {
        $logs = $this->getAuditLogs($filters + ['per_page' => 1000])->items();

        $csvData = [];
        $csvData[] = ['ID', 'User', 'Event', 'Entity Type', 'Entity ID', 'IP Address', 'Timestamp', 'Changes'];

        foreach ($logs as $log) {
            $csvData[] = [
                $log->id,
                $log->user?->name ?? 'System',
                $log->event,
                class_basename($log->auditable_type),
                $log->auditable_id,
                $log->ip_address,
                $log->created_at->toDateTimeString(),
                json_encode($log->changes)
            ];
        }

        $filename = 'audit_logs_' . now()->format('Y-m-d_His') . '.csv';
        $path = storage_path('app/exports/' . $filename);
        
        $file = fopen($path, 'w');
        foreach ($csvData as $row) {
            fputcsv($file, $row);
        }
        fclose($file);

        return $filename;
    }

    /**
     * Clean up old audit logs
     */
    public function cleanUp(int $days = 90): int
    {
        $cutoffDate = now()->subDays($days);
        
        return AuditLog::where('created_at', '<', $cutoffDate)->delete();
    }
}