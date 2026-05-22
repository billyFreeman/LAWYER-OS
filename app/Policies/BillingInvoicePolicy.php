<?php

namespace App\Policies;

use App\Models\BillingInvoice;
use App\Models\User;

class BillingInvoicePolicy extends BasePolicy
{
    /**
     * Admin/owner can view billing invoices for their tenant.
     */
    public function view(User $user, BillingInvoice $invoice): bool
    {
        return $user->tenant_id === $invoice->tenant_id
            && in_array($user->role, ['admin', 'super_admin']);
    }

    /**
     * Admin/owner can download billing invoice PDFs.
     */
    public function download(User $user, BillingInvoice $invoice): bool
    {
        return $this->view($user, $invoice);
    }
}
