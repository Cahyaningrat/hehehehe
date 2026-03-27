<?php

namespace App\Services;

use App\Models\Workspace;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    /**
     * Available plans
     */
    protected $plans = [
        'free' => [
            'name' => 'Free',
            'price' => 0,
            'max_users' => 10,
            'max_workspaces' => 1,
            'features' => ['basic_tasks', 'basic_reports']
        ],
        'basic' => [
            'name' => 'Basic',
            'price' => 9.99,
            'max_users' => 25,
            'max_workspaces' => 3,
            'features' => ['advanced_tasks', 'reports', 'reminders']
        ],
        'premium' => [
            'name' => 'Premium',
            'price' => 29.99,
            'max_users' => 100,
            'max_workspaces' => 10,
            'features' => ['all_features', 'priority_support', 'api_access']
        ],
        'enterprise' => [
            'name' => 'Enterprise',
            'price' => 99.99,
            'max_users' => 1000,
            'max_workspaces' => 50,
            'features' => ['unlimited_everything', 'dedicated_support', 'sso', 'audit_logs']
        ]
    ];

    /**
     * Get available plans
     */
    public function getPlans(): array
    {
        return $this->plans;
    }

    /**
     * Get plan details
     */
    public function getPlan(string $plan): ?array
    {
        return $this->plans[$plan] ?? null;
    }

    /**
     * Subscribe workspace to plan
     */
    public function subscribe(Workspace $workspace, string $plan, array $paymentData = []): Workspace
    {
        if (!isset($this->plans[$plan])) {
            throw new \Exception('Invalid plan selected');
        }

        return DB::transaction(function () use ($workspace, $plan, $paymentData) {
            $oldPlan = $workspace->plan;

            $workspace->update([
                'plan' => $plan,
                'max_users' => $this->plans[$plan]['max_users'],
                'settings' => array_merge($workspace->settings ?? [], [
                    'subscribed_at' => now(),
                    'payment_method' => $paymentData['payment_method'] ?? null
                ])
            ]);

            ActivityLog::create([
                'workspace_id' => $workspace->id,
                'user_id' => auth()->id(),
                'log_name' => 'subscription',
                'description' => "Subscribed to {$plan} plan",
                'subject_type' => Workspace::class,
                'subject_id' => $workspace->id,
                'properties' => [
                    'old_plan' => $oldPlan,
                    'new_plan' => $plan
                ]
            ]);

            return $workspace;
        });
    }

    /**
     * Upgrade workspace plan
     */
    public function upgrade(Workspace $workspace, string $newPlan): Workspace
    {
        if (!isset($this->plans[$newPlan])) {
            throw new \Exception('Invalid plan');
        }

        // Check if upgrade is valid (higher price)
        $currentPrice = $this->plans[$workspace->plan]['price'] ?? 0;
        $newPrice = $this->plans[$newPlan]['price'];

        if ($newPrice <= $currentPrice) {
            throw new \Exception('New plan must be higher tier');
        }

        return $this->subscribe($workspace, $newPlan);
    }

    /**
     * Downgrade workspace plan
     */
    public function downgrade(Workspace $workspace, string $newPlan): Workspace
    {
        if (!isset($this->plans[$newPlan])) {
            throw new \Exception('Invalid plan');
        }

        // Check if downgrade is valid
        $currentUsers = $workspace->users()->count();
        $newMaxUsers = $this->plans[$newPlan]['max_users'];

        if ($currentUsers > $newMaxUsers) {
            throw new \Exception("Cannot downgrade: workspace has {$currentUsers} users, but new plan only allows {$newMaxUsers}");
        }

        return $this->subscribe($workspace, $newPlan);
    }

    /**
     * Cancel subscription
     */
    public function cancel(Workspace $workspace): Workspace
    {
        return DB::transaction(function () use ($workspace) {
            $oldPlan = $workspace->plan;

            // Downgrade to free plan
            $workspace->update([
                'plan' => 'free',
                'max_users' => $this->plans['free']['max_users'],
                'settings' => array_merge($workspace->settings ?? [], [
                    'cancelled_at' => now(),
                    'cancellation_reason' => request()->input('reason')
                ])
            ]);

            ActivityLog::create([
                'workspace_id' => $workspace->id,
                'user_id' => auth()->id(),
                'log_name' => 'subscription',
                'description' => 'Cancelled subscription',
                'subject_type' => Workspace::class,
                'subject_id' => $workspace->id,
                'properties' => [
                    'old_plan' => $oldPlan,
                    'new_plan' => 'free'
                ]
            ]);

            return $workspace;
        });
    }

    /**
     * Check if workspace has feature
     */
    public function hasFeature(Workspace $workspace, string $feature): bool
    {
        $plan = $this->plans[$workspace->plan] ?? null;
        
        if (!$plan) {
            return false;
        }

        return in_array($feature, $plan['features']) || in_array('all_features', $plan['features']);
    }

    /**
     * Get workspace usage stats
     */
    public function getUsageStats(Workspace $workspace): array
    {
        $userCount = $workspace->users()->count();
        $taskCount = $workspace->tasks()->count();
        $activeTaskCount = $workspace->tasks()
            ->whereNull('completed_at')
            ->whereHas('status', fn($q) => $q->where('is_completed', false))
            ->count();

        $plan = $this->plans[$workspace->plan] ?? $this->plans['free'];

        return [
            'plan' => $workspace->plan,
            'plan_name' => $plan['name'],
            'users' => [
                'current' => $userCount,
                'limit' => $plan['max_users'],
                'percentage' => round(($userCount / $plan['max_users']) * 100, 2)
            ],
            'tasks' => [
                'total' => $taskCount,
                'active' => $activeTaskCount
            ],
            'features' => $plan['features'],
            'can_add_users' => $userCount < $plan['max_users'],
            'remaining_seats' => max(0, $plan['max_users'] - $userCount)
        ];
    }

    /**
     * Get invoice history
     */
    public function getInvoiceHistory(Workspace $workspace): array
    {
        // This would typically fetch from payment provider
        // For now, return mock data
        return [
            [
                'id' => 'inv_12345',
                'date' => now()->subMonth()->format('Y-m-d'),
                'amount' => 29.99,
                'plan' => 'premium',
                'status' => 'paid',
                'pdf_url' => '#'
            ],
            [
                'id' => 'inv_12344',
                'date' => now()->subMonths(2)->format('Y-m-d'),
                'amount' => 29.99,
                'plan' => 'premium',
                'status' => 'paid',
                'pdf_url' => '#'
            ]
        ];
    }

    /**
     * Update payment method
     */
    public function updatePaymentMethod(Workspace $workspace, array $paymentData): Workspace
    {
        // This would integrate with payment provider
        $workspace->update([
            'settings' => array_merge($workspace->settings ?? [], [
                'payment_method' => $paymentData['payment_method'],
                'payment_method_updated_at' => now()
            ])
        ]);

        return $workspace;
    }

    /**
     * Get subscription status
     */
    public function getSubscriptionStatus(Workspace $workspace): array
    {
        $plan = $this->plans[$workspace->plan] ?? $this->plans['free'];
        $settings = $workspace->settings ?? [];

        $status = 'active';
        $message = null;

        // Check if cancelled
        if (isset($settings['cancelled_at'])) {
            $status = 'cancelled';
            $message = 'Subscription cancelled on ' . \Carbon\Carbon::parse($settings['cancelled_at'])->format('M d, Y');
        }

        // Check if trial
        if ($workspace->plan === 'free' && !isset($settings['subscribed_at'])) {
            $status = 'trial';
            $message = 'Trial period';
        }

        return [
            'status' => $status,
            'plan' => $workspace->plan,
            'plan_name' => $plan['name'],
            'message' => $message,
            'subscribed_at' => isset($settings['subscribed_at']) 
                ? \Carbon\Carbon::parse($settings['subscribed_at'])->format('Y-m-d')
                : null,
            'next_billing' => $workspace->plan !== 'free' 
                ? now()->addMonth()->format('Y-m-d')
                : null
        ];
    }
}