<?php

namespace App\Policies;

use App\Models\CaseExpense;
use App\Models\User;

class CaseExpensePolicy extends BasePolicy
{
    /**
     * Admin and Lawyer can view allocations for cases they can see.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * View a specific allocation.
     */
    public function view(User $user, CaseExpense $allocation): bool
    {
        return $this->isSameTenant($user, $allocation)
            && in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Create allocation.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Update allocation (e.g. recovery status).
     */
    public function update(User $user, CaseExpense $allocation): bool
    {
        return $this->isSameTenant($user, $allocation)
            && in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Delete allocation.
     */
    public function delete(User $user, CaseExpense $allocation): bool
    {
        return $this->isSameTenant($user, $allocation)
            && in_array($user->role, ['admin', 'lawyer']);
    }
}
