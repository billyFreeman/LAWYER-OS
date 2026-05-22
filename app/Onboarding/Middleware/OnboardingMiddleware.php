<?php

namespace App\Onboarding\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Onboarding\Enums\TenantStatus;

class OnboardingMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            if ($user->isSuperAdmin()) {
                return $next($request);
            }

            if ($user->tenant && $user->tenant->status === TenantStatus::ONBOARDING->value) {
                if (!$request->routeIs('register')) {
                    return redirect()->route('register', ['locale' => app()->getLocale()]);
                }
            } elseif ($user->tenant && $user->tenant->status === TenantStatus::ACTIVE->value) {
                if ($request->routeIs('register')) {
                    return redirect()->route('dashboard', ['locale' => app()->getLocale()]);
                }
            }
        }

        return $next($request);
    }
}
