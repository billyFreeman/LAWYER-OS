<?php

namespace App\Traits;

trait TenantAwareJob
{
    use \Illuminate\Queue\SerializesModels;

    public ?int $tenantId;

    /**
     * Capture the tenant context when the job is constructed.
     */
    public function captureTenantContext(): void
    {
        $this->tenantId = tenant();
    }

    /**
     * Restore the tenant context before the job executes.
     */
    public function restoreTenantContext(): void
    {
        if ($this->tenantId) {
            app()->instance('tenant_id', $this->tenantId);
        } else {
            app()->instance('tenant_id', 0); // Super admin / no tenant
        }
    }
}
