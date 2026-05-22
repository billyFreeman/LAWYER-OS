<?php

namespace App\Livewire\Billing;

use App\Models\BillingInvoice;
use Livewire\Component;
use Livewire\WithPagination;

class BillingHistory extends Component
{
    use WithPagination;

    public function render()
    {
        $tenant   = auth()->user()->tenant;
        $invoices = BillingInvoice::where('tenant_id', $tenant->id)
            ->with('subscription.plan')
            ->latest()
            ->paginate(10);

        return view('livewire.billing.billing-history', compact('invoices'));
    }
}
