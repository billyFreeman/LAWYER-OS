<?php

namespace App\Livewire\Billing;

use App\Services\Billing\SubscriptionService;
use App\Services\Billing\UsageTrackingService;
use Livewire\Component;

class SubscriptionDashboard extends Component
{
    public function render(
        SubscriptionService $subscriptionService,
        UsageTrackingService $usageTracking,
    ) {
        $tenant = auth()->user()->tenant;

        if (!$tenant) {
            return <<<'HTML'
                <div></div>
            HTML;
        }

        $subscription = $subscriptionService->getActiveSubscription($tenant);
        $usageSummary = $usageTracking->getSummary($tenant);

        return view('livewire.billing.subscription-dashboard', compact('tenant', 'subscription', 'usageSummary'));
    }
}
