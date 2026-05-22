<?php

if (!function_exists('tenant')) {
    /**
     * Get the current tenant ID from the application container or auth fallback.
     */
    function tenant()
    {
        if (app()->bound('tenant_id')) {
            return app('tenant_id');
        }
        
        return auth()->check() ? auth()->user()->tenant_id : null;
    }
}
