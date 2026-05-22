<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

abstract class BasePolicy
{
    use HandlesAuthorization;

    /**
     * Super admins automatically bypass all policy checks.
     */
    public function before(User $user, $ability)
    {
        if ($user->role === 'super_admin') {
            return true;
        }
    }

    /**
     * Reusable check to ensure the user and the resource belong to the same tenant.
     */
    protected function isSameTenant(User $user, $model): bool
    {
        return $user->tenant_id === $model->tenant_id;
    }
}
