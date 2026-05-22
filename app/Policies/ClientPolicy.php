<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        // Admin and Lawyer can view all clients in their tenant
        return in_array($user->role, ['admin', 'lawyer']);
    }

    public function view(User $user, Client $client): bool
    {
        if (!$this->isSameTenant($user, $client)) {
            return false;
        }

        if (in_array($user->role, ['admin', 'lawyer'])) {
            return true;
        }

        // A client can only view their own record
        return $user->role === 'client' && $user->id === $client->user_id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'lawyer']);
    }

    public function update(User $user, Client $client): bool
    {
        if (!$this->isSameTenant($user, $client)) {
            return false;
        }

        // Only Admin and Lawyer can update clients
        return in_array($user->role, ['admin', 'lawyer']);
    }

    public function delete(User $user, Client $client): bool
    {
        if (!$this->isSameTenant($user, $client)) {
            return false;
        }

        // Only Admin can delete clients
        return $user->role === 'admin';
    }
}
