<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;

class ExpensePolicy extends BasePolicy
{
    /**
     * Admin and Lawyer can browse the expense list.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Admin and Lawyer can view any expense in their own tenant.
     */
    public function view(User $user, Expense $expense): bool
    {
        return $this->isSameTenant($user, $expense)
            && in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Admin and Lawyer can create expenses.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Admin and Lawyer can update expenses.
     * Business rule: Lawyers can only edit their own expenses.
     * Admins can edit any expense in the tenant.
     */
    public function update(User $user, Expense $expense): bool
    {
        if (!$this->isSameTenant($user, $expense)) {
            return false;
        }

        if ($user->role === 'admin') {
            return true;
        }

        // Lawyers can only edit expenses they created
        return $user->role === 'lawyer' && $expense->created_by === $user->id;
    }

    /**
     * Only Admins can delete expenses.
     * Lawyers cannot delete firm financial history — audit integrity requirement.
     */
    public function delete(User $user, Expense $expense): bool
    {
        return $this->isSameTenant($user, $expense)
            && $user->role === 'admin';
    }

    /**
     * Admins can restore soft-deleted expenses.
     */
    public function restore(User $user, Expense $expense): bool
    {
        return $this->isSameTenant($user, $expense)
            && $user->role === 'admin';
    }

    /**
     * Download receipt — admin and lawyer, same tenant.
     */
    public function downloadReceipt(User $user, Expense $expense): bool
    {
        return $this->isSameTenant($user, $expense)
            && in_array($user->role, ['admin', 'lawyer']);
    }
}
