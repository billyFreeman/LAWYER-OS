<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DocumentPolicy extends BasePolicy
{
    /**
     * Admin and Lawyer can view documents.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'lawyer', 'super_admin']);
    }

    /**
     * User can view a document if it belongs to their tenant.
     */
    public function view(User $user, Document $document): bool
    {
        if ($user->role === 'super_admin') return true;
        return $this->isSameTenant($user, $document);
    }

    /**
     * Admin and Lawyer can upload documents.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'lawyer', 'super_admin']);
    }

    /**
     * User can update a document if it belongs to their tenant.
     */
    public function update(User $user, Document $document): bool
    {
        if ($user->role === 'super_admin') return true;

        if (!$this->isSameTenant($user, $document)) {
            return false;
        }

        return in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * User can delete a document if it belongs to their tenant and they are admin.
     */
    public function delete(User $user, Document $document): bool
    {
        if ($user->role === 'super_admin') return true;

        if (!$this->isSameTenant($user, $document)) {
            return false;
        }

        return $user->role === 'admin';
    }
}
