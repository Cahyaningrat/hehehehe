<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use App\Services\FocusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FocusController extends Controller
{
    public function __construct(
        private FocusService $focusService
    ) {}

    public function index(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $focus = $this->focusService->getFocusRecommendations(
            $request->user(),
            $workspace
        );

        return response()->json([
            'success' => true,
            'data' => $focus
        ]);
    }

    public function tasks(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $tasks = $this->focusService->getFocusTasks(
            $request->user(),
            $workspace,
            $request->only(['limit', 'include_completed'])
        );

        return response()->json([
            'success' => true,
            'data' => $tasks
        ]);
    }

    public function capacity(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $capacity = $this->focusService->getUserCapacity(
            $request->user(),
            $workspace
        );

        return response()->json([
            'success' => true,
            'data' => $capacity
        ]);
    }

    public function updateCapacity(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'daily_capacity_hours' => 'integer|min:1|max:24',
            'focus_tags' => 'array',
            'focus_tags.*' => 'exists:tags,id',
            'blocked_slots' => 'array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $capacity = $this->focusService->updateUserCapacity(
            $request->user(),
            $workspace,
            $validator->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Capacity updated successfully',
            'data' => $capacity
        ]);
    }

    public function history(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $history = $this->focusService->getFocusHistory(
            $request->user(),
            $workspace,
            $request->get('days', 7)
        );

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }

    public function energy(Request $request): JsonResponse
    {
        $recommendations = $this->focusService->getEnergyRecommendations(
            $request->user()
        );

        return response()->json([
            'success' => true,
            'data' => $recommendations
        ]);
    }
}