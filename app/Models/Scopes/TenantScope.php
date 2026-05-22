<?php

namespace App\Models\Scopes;

use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        // 🛡️ Super Admin Bypass: They see everything
        if (auth()->check() && auth()->user()->role === 'super_admin') {
            return;
        }

        // 🔍 Resolve Tenant ID
        $tenantId = tenant();

        // 🔒 Security Constraint:
        // If no tenant is resolved (e.g., Guest or Auth error), 
        // we MUST NOT throw an exception as it breaks guest routes (Login, Onboarding).
        // Instead, we scope to a non-existent ID to ensure zero data leakage.
        if (!$tenantId) {
            $builder->where($model->getTable() . '.tenant_id', 0); // 0 is reserved/safe
            return;
        }

        $builder->where($model->getTable() . '.tenant_id', $tenantId);
    }
}
