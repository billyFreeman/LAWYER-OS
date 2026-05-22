<?php

namespace App\Policies;

use App\Models\LegalCase;
use App\Models\User;

class LegalCasePolicy extends BasePolicy
{
    /**
     * Super admin handled in BasePolicy::before()
     */

    public function viewAny(User $user)
    {
        return in_array($user->role, ['admin', 'lawyer', 'client', 'super_admin']);
    }

    public function view(User $user, LegalCase $case)
    {
        // 🛡️ Client: Strict check on user_id relation
        if ($user->role === 'client') {
            return $case->client && $case->client->user_id === $user->id;
        }

        // 🏢 Admin/Lawyer: Tenant isolation
        if (in_array($user->role, ['admin', 'lawyer'])) {
            return $this->isSameTenant($user, $case);
        }

        return false;
    }

    public function create(User $user)
    {
        return in_array($user->role, ['admin', 'lawyer']);
    }

    public function update(User $user, LegalCase $case)
    {
        if (in_array($user->role, ['admin', 'lawyer'])) {
            return $this->isSameTenant($user, $case);
        }

        return false;
    }

    public function delete(User $user, LegalCase $case)
    {
        return $user->role === 'admin' && $this->isSameTenant($user, $case);
    }
}