<?php

namespace App\Policies;

use App\Models\ExpenseCategory;
use App\Models\User;

class ExpenseCategoryPolicy extends BasePolicy
{
    /**
     * All authenticated users can view categories (system + own tenant).
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Only admins can create custom tenant categories.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Only admins can update categories.
     * System categories (is_system=true) are immutable — enforced in service.
     */
    public function update(User $user, ExpenseCategory $category): bool
    {
        if ($category->is_system) {
            return false; // System categories are globally immutable
        }

        return $user->role === 'admin'
            && $user->tenant_id === $category->tenant_id;
    }

    /**
     * Only admins can delete custom categories.
     * System categories cannot be deleted.
     */
    public function delete(User $user, ExpenseCategory $category): bool
    {
        if ($category->is_system) {
            return false;
        }

        return $user->role === 'admin'
            && $user->tenant_id === $category->tenant_id;
    }
}
