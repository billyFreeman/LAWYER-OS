<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantIsVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip for super_admin
        if (auth()->check() && auth()->user()->isSuperAdmin()) {
            return $next($request);
        }

        $tenantId = tenant();
        $tenant = \App\Models\Tenant::find($tenantId);

        if (!$tenant || $tenant->status !== \App\Onboarding\Enums\TenantStatus::ACTIVE->value) {
            return redirect()->route('verification.notice', ['locale' => app()->getLocale()]);
        }

        return $next($request);
    }
}
