<?php

namespace App\Http\Middleware;

use App\Services\Billing\FeatureGateService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureFeatureAccess
{
    public function __construct(
        private readonly FeatureGateService $featureGate
    ) {}

    /**
     * Gate access to a route by a feature flag.
     *
     * Usage in routes:
     *   ->middleware('feature:ai_generation')
     *   ->middleware('feature:e_signature')
     *   ->middleware('feature:client_portal')
     */
    public function handle(Request $request, Closure $next, string $feature)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401);
        }

        // Super admins always have all features
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $tenant = $user->tenant;

        if (!$tenant) {
            abort(403, __('billing.feature_not_available', ['feature' => $feature]));
        }

        if (!$this->featureGate->canUseFeature($tenant, $feature)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('billing.feature_not_available', ['feature' => $feature]),
                    'upgrade_url' => route('billing.plans', ['locale' => app()->getLocale()]),
                ], 403);
            }

            return redirect()
                ->route('billing.plans', ['locale' => app()->getLocale()])
                ->with('warning', __('billing.upgrade_required', ['feature' => $feature]));
        }

        return $next($request);
    }
}
