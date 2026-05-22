<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy extends BasePolicy
{
    /**
     * Admin handled in BasePolicy (but we don't have a BasePolicy for Task yet).
     * Actually, if we use BasePolicy, admin gets bypass. But let's be explicit or use standard.
     */

    public function viewAny(User $user)
    {
        // Admin, lawyer, and regular staff (client=NO) can view tasks.
        // We'll filter the list based on role in the Service/Repository.
        // But for permission to even hit the index route:
        return $user->role !== 'client';
    }

    public function view(User $user, Task $task)
    {
        if ($user->role === 'client') {
            return false; // NO client access
        }

        if (in_array($user->role, ['admin', 'lawyer'])) {
            return $user->tenant_id === $task->tenant_id;
        }

        // Assigned user can view
        return $user->id === $task->assigned_to;
    }

    public function create(User $user)
    {
        return in_array($user->role, ['admin', 'lawyer']);
    }

    public function update(User $user, Task $task)
    {
        if ($user->role === 'client') {
            return false;
        }

        if (in_array($user->role, ['admin', 'lawyer'])) {
            return $user->tenant_id === $task->tenant_id;
        }

        // Assigned user can update their tasks (e.g. status)
        return $user->id === $task->assigned_to;
    }

    public function delete(User $user, Task $task)
    {
        if (in_array($user->role, ['admin', 'lawyer'])) {
            return $user->tenant_id === $task->tenant_id;
        }

        return false; // Assigned user cannot delete
    }
}
