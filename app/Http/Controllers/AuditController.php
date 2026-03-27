<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuditController extends Controller
{
    public function __construct(
        private AuditService $auditService
    ) {}

    public function index(Request $request): JsonResponse
    {
        if (!$request->user()->hasPermission('view_audit_logs')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $filters = $request->only([
            'user_id', 'event', 'auditable_type', 'auditable_id',
            'from_date', 'to_date', 'tag', 'ip_address'
        ]);

        $logs = $this->auditService->getAuditLogs($filters);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    public function stats(Request $request): JsonResponse
    {
        if (!$request->user()->hasPermission('view_audit_logs')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'from_date' => 'date',
            'to_date' => 'date|after_or_equal:from_date'
        ]);

        $stats = $this->auditService->getAuditStats(
            $validator->validated()
        );

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    public function entity(Request $request): JsonResponse
    {
        if (!$request->user()->hasPermission('view_audit_logs')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'entity_type' => 'required|string',
            'entity_id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $entity = app($request->entity_type)->find($request->entity_id);

        if (!$entity) {
            return response()->json([
                'success' => false,
                'message' => 'Entity not found'
            ], 404);
        }

        $history = $this->auditService->getEntityHistory($entity);

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }

    public function export(Request $request): JsonResponse
    {
        if (!$request->user()->hasPermission('view_audit_logs')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'from_date' => 'date',
            'to_date' => 'date|after_or_equal:from_date'
        ]);

        $filename = $this->auditService->exportAuditLogs(
            $validator->validated()
        );

        return response()->json([
            'success' => true,
            'data' => [
                'download_url' => url("/api/audit/download/{$filename}")
            ]
        ]);
    }
}