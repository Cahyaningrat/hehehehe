<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    public function __construct(
        private SubscriptionService $subscriptionService
    ) {}

    public function plans(): JsonResponse
    {
        $plans = $this->subscriptionService->getPlans();

        return response()->json([
            'success' => true,
            'data' => $plans
        ]);
    }

    public function current(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $status = $this->subscriptionService->getSubscriptionStatus($workspace);
        $usage = $this->subscriptionService->getUsageStats($workspace);

        return response()->json([
            'success' => true,
            'data' => [
                'status' => $status,
                'usage' => $usage
            ]
        ]);
    }

    public function subscribe(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('manage', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'plan' => 'required|in:free,basic,premium,enterprise',
            'payment_method' => 'required_if:plan,!=,free|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $workspace = $this->subscriptionService->subscribe(
            $workspace,
            $request->plan,
            $request->only(['payment_method'])
        );

        return response()->json([
            'success' => true,
            'message' => 'Subscribed successfully',
            'data' => $workspace
        ]);
    }

    public function upgrade(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('manage', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'plan' => 'required|in:basic,premium,enterprise'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $workspace = $this->subscriptionService->upgrade(
            $workspace,
            $request->plan
        );

        return response()->json([
            'success' => true,
            'message' => 'Plan upgraded successfully',
            'data' => $workspace
        ]);
    }

    public function downgrade(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('manage', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'plan' => 'required|in:free,basic,premium'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $workspace = $this->subscriptionService->downgrade(
            $workspace,
            $request->plan
        );

        return response()->json([
            'success' => true,
            'message' => 'Plan downgraded successfully',
            'data' => $workspace
        ]);
    }

    public function cancel(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('manage', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $workspace = $this->subscriptionService->cancel($workspace);

        return response()->json([
            'success' => true,
            'message' => 'Subscription cancelled successfully',
            'data' => $workspace
        ]);
    }

    public function invoices(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('view', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $invoices = $this->subscriptionService->getInvoiceHistory($workspace);

        return response()->json([
            'success' => true,
            'data' => $invoices
        ]);
    }

    public function updatePaymentMethod(Request $request, Workspace $workspace): JsonResponse
    {
        if (!$request->user()->can('manage', $workspace)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $workspace = $this->subscriptionService->updatePaymentMethod(
            $workspace,
            $validator->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Payment method updated successfully',
            'data' => $workspace
        ]);
    }
}