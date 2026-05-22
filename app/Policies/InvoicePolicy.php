<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy extends BasePolicy
{
    /**
     * Admin and Lawyer can view the invoice list.
     * Clients cannot browse all invoices — they use the client portal.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Admin/Lawyer can view any invoice in their tenant.
     * Client can only view invoices issued to their own client record.
     */
    public function view(User $user, Invoice $invoice): bool
    {
        if (!$this->isSameTenant($user, $invoice)) {
            return false;
        }

        if (in_array($user->role, ['admin', 'lawyer'])) {
            return true;
        }

        // Client can only see invoices linked to their client record
        if ($user->role === 'client') {
            // FIX B: Use already-loaded relation to prevent N+1. 
            // TODO (Phase 2): Store client_user_id on invoices table (FIX C) for zero-query policy check.
            $client = $invoice->relationLoaded('client')
                ? $invoice->client
                : $invoice->load('client')->client;

            return $client?->user_id === $user->id;
        }

        return false;
    }

    /**
     * Only Admin and Lawyer can create invoices.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Only Admin and Lawyer can update invoices (service enforces draft-only rule).
     */
    public function update(User $user, Invoice $invoice): bool
    {
        if (!$this->isSameTenant($user, $invoice)) {
            return false;
        }

        return in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Only Admin can delete invoices.
     */
    public function delete(User $user, Invoice $invoice): bool
    {
        if (!$this->isSameTenant($user, $invoice)) {
            return false;
        }

        return $user->role === 'admin';
    }

    /**
     * Admin and Lawyer can send an invoice.
     */
    public function send(User $user, Invoice $invoice): bool
    {
        if (!$this->isSameTenant($user, $invoice)) {
            return false;
        }

        return in_array($user->role, ['admin', 'lawyer']);
    }

    /**
     * Admin and Lawyer can mark an invoice as paid.
     */
    public function markPaid(User $user, Invoice $invoice): bool
    {
        if (!$this->isSameTenant($user, $invoice)) {
            return false;
        }

        return in_array($user->role, ['admin', 'lawyer']);
    }
}
