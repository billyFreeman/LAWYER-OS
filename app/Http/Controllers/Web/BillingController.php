<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BillingInvoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\Billing\FeatureGateService;
use App\Services\Billing\SubscriptionService;
use App\Services\Billing\UsageTrackingService;
use App\Services\Payment\PaymentGatewayFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
        private readonly UsageTrackingService $usageTracking,
        private readonly FeatureGateService $featureGate,
    ) {}

    /**
     * Main billing dashboard — current subscription + usage.
     */
    public function dashboard(Request $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            if (Auth::user()->isSuperAdmin()) {
                return redirect()->route('tenants.index', ['locale' => app()->getLocale()]);
            }
            abort(403, 'You do not have an associated law firm.');
        }

        $subscription = $this->subscriptionService->getActiveSubscription($tenant);
        $usageSummary = $this->usageTracking->getSummary($tenant);
        $plan         = $subscription?->plan;

        return view('billing.dashboard', compact('tenant', 'subscription', 'plan', 'usageSummary'));
    }

    /**
     * Plans comparison index.
     */
    public function plans(Request $request)
    {
        $tenant = Auth::user()->tenant;
        
        if (!$tenant) {
            abort(403, 'You do not have an associated law firm.');
        }

        $plans        = Plan::getPublicPlans();
        $subscription = $this->subscriptionService->getActiveSubscription($tenant);

        return view('billing.plans', compact('plans', 'subscription', 'tenant'));
    }

    /**
     * Billing invoice history.
     */
    public function history(Request $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            abort(403, 'You do not have an associated law firm.');
        }

        $invoices = BillingInvoice::where('tenant_id', $tenant->id)
            ->with('subscription.plan')
            ->latest()
            ->paginate(15);

        return view('billing.history', compact('invoices', 'tenant'));
    }

    /**
     * Initiate a subscription to a plan.
     */
    public function subscribe(Request $request, string $locale, Plan $plan)
    {
        $this->authorize('create', Subscription::class);

        $request->validate([
            'billing_cycle' => ['required', 'in:monthly,yearly'],
        ]);

        $tenant  = Auth::user()->tenant;
        $cycle   = \App\Enums\BillingCycle::from($request->billing_cycle);
        $gateway = PaymentGatewayFactory::make();

        // Create subscription
        $subscription = $this->subscriptionService->createForTenant($tenant, $plan, $cycle);

        // Get the pending billing invoice
        $invoice = $subscription->billingInvoices()->latest()->first();

        // For mock gateway: auto-approve (dev mode)
        if ($gateway->getGatewayName() === 'mock') {
            app(\App\Services\Billing\SubscriptionBillingService::class)->markPaid($invoice, [
                'gateway'            => 'mock',
                'gateway_invoice_id' => 'MOCK-' . strtoupper(uniqid()),
            ]);

            return redirect()
                ->route('billing.dashboard', ['locale' => app()->getLocale()])
                ->with('success', __('billing.subscribed_successfully', ['plan' => $plan->name]));
        }

        // For real gateways: redirect to checkout
        $checkout = $gateway->createCheckout($invoice);

        return redirect()->away($checkout['checkout_url']);
    }

    /**
     * Cancel the active subscription.
     */
    public function cancel(Request $request)
    {
        $tenant       = Auth::user()->tenant;
        $subscription = $this->subscriptionService->getActiveSubscription($tenant);

        if (!$subscription) {
            return back()->with('error', __('billing.no_active_subscription'));
        }

        $this->authorize('cancel', $subscription);

        $this->subscriptionService->cancel($subscription);

        return redirect()
            ->route('billing.dashboard', ['locale' => app()->getLocale()])
            ->with('success', __('billing.canceled_successfully'));
    }
}
