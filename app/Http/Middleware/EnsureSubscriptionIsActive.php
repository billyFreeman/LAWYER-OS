<?php

namespace App\Http\Middleware;

use App\Enums\SubscriptionStatus;
use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class EnsureSubscriptionIsActive
{
    /**
     * Redirect tenants without a valid active or trial subscription.
     * Super admins bypass this check entirely.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // No authenticated user — let the auth middleware handle it
        if (!$user) {
            return $next($request);
        }

        // Super admins are never blocked by subscription checks
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Allow billing routes themselves to avoid redirect loops
        if ($request->routeIs('billing.*')) {
            return $next($request);
        }

        $tenantId = $user->tenant_id;

        if (!$tenantId) {
            return $next($request);
        }

        $isValid = Cache::remember(
            "billing.subscription_valid.{$tenantId}",
            300, // cache for 5 minutes
            function () use ($tenantId) {
                $tenant = Tenant::with('activeSubscription')->find($tenantId);

                if (!$tenant) {
                    return false;
                }

                $sub = $tenant->activeSubscription()->first();

                if (!$sub) {
                    return false;
                }

                return in_array($sub->status->value, [
                    SubscriptionStatus::Active->value,
                    SubscriptionStatus::Trial->value,
                ]);
            }
        );

        if (!$isValid) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('billing.subscription_required'),
                ], 402);
            }

            return redirect()
                ->route('billing.plans', ['locale' => app()->getLocale()])
                ->with('warning', __('billing.subscription_required'));
        }

        return $next($request);
    }
}
