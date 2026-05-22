<?php

namespace App\Policies;

use App\Models\BillingInvoice;
use App\Models\Subscription;
use App\Models\User;

class SubscriptionPolicy extends BasePolicy
{
    /**
     * Admin and owner can view their subscription.
     */
    public function view(User $user, Subscription $subscription): bool
    {
        return $this->isSameTenant($user, $subscription)
            && in_array($user->role, ['admin', 'super_admin']);
    }

    /**
     * Only admin/owner can initiate a subscription.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'super_admin']);
    }

    /**
     * Only admin/owner can cancel.
     */
    public function cancel(User $user, Subscription $subscription): bool
    {
        return $this->isSameTenant($user, $subscription)
            && in_array($user->role, ['admin', 'super_admin']);
    }
}
