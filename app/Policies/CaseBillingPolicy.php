<?php

namespace App\Policies;

use App\Models\CaseBilling;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CaseBillingPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Tenant scope handles isolation
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CaseBilling $caseBilling): bool
    {
        return $user->tenant_id === $caseBilling->tenant_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CaseBilling $caseBilling): bool
    {
        // Paid invoices should not be editable by standard users without authorization
        if ($caseBilling->isPaid() && !$user->isAdmin()) {
            return false;
        }

        return $user->tenant_id === $caseBilling->tenant_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CaseBilling $caseBilling): bool
    {
        // Paid invoices cannot be deleted
        if ($caseBilling->isPaid()) {
            return false;
        }

        return $user->tenant_id === $caseBilling->tenant_id;
    }
}
