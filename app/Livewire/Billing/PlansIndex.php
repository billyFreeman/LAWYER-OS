<?php

namespace App\Livewire\Billing;

use App\Models\Plan;
use App\Services\Billing\SubscriptionService;
use Livewire\Component;

class PlansIndex extends Component
{
    public string $billingCycle = 'monthly';

    public function toggleCycle(): void
    {
        $this->billingCycle = $this->billingCycle === 'monthly' ? 'yearly' : 'monthly';
    }

    public function render(SubscriptionService $subscriptionService)
    {
        $plans  = Plan::getPublicPlans();
        $tenant = auth()->user()->tenant;
        
        if (!$tenant) {
            return <<<'HTML'
                <div></div>
            HTML;
        }

        $subscription = $subscriptionService->getActiveSubscription($tenant);

        return view('livewire.billing.plans-index', compact('plans', 'subscription'));
    }
}
