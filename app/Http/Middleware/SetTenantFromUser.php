<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTenantFromUser
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        // 🛡️ Super Admin Bypass
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        // 🔒 Enforce Tenant for everyone else
        if (!$user->tenant_id) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized: Missing tenant context.'
                ], 401);
            }
            abort(403, 'Tenant not found.');
        }

        app()->instance('tenant_id', $user->tenant_id);

        return $next($request);
    }
}
