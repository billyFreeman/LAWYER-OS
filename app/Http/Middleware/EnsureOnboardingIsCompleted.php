<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboardingIsCompleted
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            // If user is not super_admin and has a tenant that hasn't completed onboarding
            if (!$user->isSuperAdmin() && $user->tenant && !$user->tenant->is_onboarding_completed) {
                // Prevent infinite redirect loop
                if (!$request->routeIs('register')) {
                    return redirect()->route('register', ['locale' => app()->getLocale()]);
                }
            }
        }

        return $next($request);
    }
}
