<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentStoragePolicy
{
    public function upload(User $user): bool
    {
        return $user->isSuperAdmin() || $user->tenant_id !== null;
    }

    public function view(User $user, Document $document): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        return $document->tenant_id === $user->tenant_id;
    }

    public function download(User $user, Document $document): bool
    {
        return $this->view($user, $document);
    }

    public function delete(User $user, Document $document): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        return $document->tenant_id === $user->tenant_id;
    }

    public function share(User $user, Document $document): bool
    {
        return $this->view($user, $document);
    }
}
