<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Hearing;
use Illuminate\Auth\Access\HandlesAuthorization;

class HearingPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'lawyer', 'paralegal']);
    }

    public function view(User $user, Hearing $hearing): bool
    {
        return $user->tenant_id === $hearing->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'lawyer', 'paralegal']);
    }

    public function update(User $user, Hearing $hearing): bool
    {
        return $user->tenant_id === $hearing->tenant_id && $user->hasRole(['admin', 'lawyer', 'paralegal']);
    }

    public function delete(User $user, Hearing $hearing): bool
    {
        return $user->tenant_id === $hearing->tenant_id && $user->hasRole(['admin']);
    }
}
