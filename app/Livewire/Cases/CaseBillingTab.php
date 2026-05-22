<?php

namespace App\Livewire\Cases;

use App\Models\LegalCase;
use App\Models\CaseBilling;
use Livewire\Component;
use Livewire\WithPagination;

class CaseBillingTab extends Component
{
    use WithPagination;

    public LegalCase $case;
    public $search = '';
    public $status = '';

    protected $listeners = ['billingUpdated' => '$refresh'];

    public function mount(LegalCase $case)
    {
        $this->case = $case;
    }

    public function render()
    {
        $stats = $this->case->profitability();
        
        $billings = $this->case->billings()
            ->with(['items', 'payments', 'client'])
            ->when($this->search, fn($q) => $q->where('invoice_number', 'like', "%{$this->search}%"))
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.cases.case-billing-tab', [
            'billings' => $billings,
            'stats' => $stats,
        ]);
    }

    public function downloadPdf($id)
    {
        $billing = CaseBilling::findOrFail($id);
        $this->authorize('view', $billing);
        return redirect()->route('cases.billing.download', ['locale' => app()->getLocale(), 'billing' => $billing->id]);
    }

    public function viewInvoice($id)
    {
        $billing = CaseBilling::findOrFail($id);
        $this->authorize('view', $billing);
        return redirect()->route('cases.billing.show', ['locale' => app()->getLocale(), 'billing' => $billing->id]);
    }

    public function deleteBilling($id)
    {
        $billing = CaseBilling::findOrFail($id);
        
        $this->authorize('delete', $billing);

        $billing->delete();
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('cases.billing.messages.deleted')
        ]);
    }
}
