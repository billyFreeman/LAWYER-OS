<?php

namespace App\Livewire\Cases;

use App\Enums\CaseBillingPaymentMethod;
use App\Models\CaseBilling;
use App\Services\CaseBillingService;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class BillingPaymentsManager extends ModalComponent
{
    public CaseBilling $billing;
    
    public $amount = 0;
    public $payment_method = 'bank_transfer';
    public $payment_date = '';
    public $reference = '';
    public $notes = '';

    public function mount(CaseBilling $billing)
    {
        $this->billing = $billing;
        $this->amount = (float)$billing->balance_due;
        $this->payment_date = now()->format('Y-m-d');
    }

    public function save(CaseBillingService $service)
    {
        $this->validate([
            'amount' => 'required|numeric|min:0.01|max:' . ($this->billing->balance_due + 0.01),
            'payment_method' => 'required',
            'payment_date' => 'required|date',
        ]);

        $service->registerPayment($this->billing->id, [
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'payment_date' => $this->payment_date,
            'reference' => $this->reference,
            'notes' => $this->notes,
            'received_by' => auth()->id(),
        ]);

        $this->closeModal();
        $this->dispatch('billingUpdated');
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('cases.billing.messages.payment_recorded')
        ]);
    }

    public function render()
    {
        $payments = $this->billing->payments()->orderBy('payment_date', 'desc')->get();

        return view('livewire.cases.billing-payments-manager', [
            'payments' => $payments
        ]);
    }

    public static function modalMaxWidth(): string
    {
        return '2xl';
    }
}
