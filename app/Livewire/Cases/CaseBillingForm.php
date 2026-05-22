<?php

namespace App\Livewire\Cases;

use App\Enums\CaseBillingItemType;
use App\Models\LegalCase;
use App\Models\CaseBilling;
use App\Models\CaseExpense;
use App\Services\CaseBillingService;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class CaseBillingForm extends ModalComponent
{
    public ?LegalCase $case = null;
    public ?CaseBilling $billing = null;

    public $title = '';
    public $description = '';
    public $due_date = '';
    public $prefix = 'INV';
    public $tax_rate = 0;
    
    public array $items = [];
    
    // For item entry
    public $newItemType = 'service';
    public $newItemDesc = '';
    public $newItemQty = 1;
    public $newItemPrice = 0;
    public $selectedExpenseId = null;

    public function mount(LegalCase $case = null, CaseBilling $billing = null)
    {
        $this->case = $case;
        $this->billing = $billing;

        if ($this->billing && $this->billing->exists) {
            $this->title = $this->billing->title;
            $this->description = $this->billing->description;
            $this->due_date = $this->billing->due_date?->format('Y-m-d');
            $this->tax_rate = $this->billing->tax_rate;
            $this->items = $this->billing->items->map(fn($i) => [
                'type' => $i->type->value,
                'description' => $i->description,
                'quantity' => (float)$i->quantity,
                'unit_price' => (float)$i->unit_price,
                'total' => (float)$i->total,
                'related_expense_id' => $i->related_expense_id,
            ])->toArray();
        } else {
            $this->due_date = now()->addDays(14)->format('Y-m-d');
            // Default first item
            $this->addItem();
        }
    }

    public function addItem()
    {
        $this->items[] = [
            'type' => 'service',
            'description' => '',
            'quantity' => 1,
            'unit_price' => 0,
            'total' => 0,
            'related_expense_id' => null,
        ];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function updateItemTotal($index)
    {
        $this->items[$index]['total'] = $this->items[$index]['quantity'] * $this->items[$index]['unit_price'];
    }

    /**
     * Add a recoverable expense as a billing item
     */
    public function addRecoverableExpense($expenseId)
    {
        $expense = CaseExpense::with('expense')->findOrFail($expenseId);
        
        $this->items[] = [
            'type' => CaseBillingItemType::ExpenseRecovery->value,
            'description' => $expense->expense->name ?? __('cases.billing.types.expense_recovery'),
            'quantity' => 1,
            'unit_price' => (float)$expense->allocated_amount,
            'total' => (float)$expense->allocated_amount,
            'related_expense_id' => $expense->id,
        ];

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('cases.billing.messages.expense_added')
        ]);
    }

    public function save(CaseBillingService $service)
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ]);

        $data = [
            'tenant_id' => auth()->user()->tenant_id,
            'case_id' => $this->case->id,
            'client_id' => $this->case->client_id,
            'title' => $this->title,
            'description' => $this->description,
            'due_date' => $this->due_date,
            'tax_rate' => $this->tax_rate,
            'created_by' => auth()->id(),
            'prefix' => $this->prefix,
        ];

        if ($this->billing && $this->billing->exists) {
            $service->updateInvoice($this->billing, $data, $this->items);
        } else {
            $service->createInvoice($data, $this->items);
        }

        $this->closeModal();
        $this->dispatch('billingUpdated');
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $this->billing ? __('cases.billing.messages.updated') : __('cases.billing.messages.created')
        ]);
    }

    public function render()
    {
        $recoverableExpenses = $this->case->caseExpenses()
            ->where('is_recoverable', true)
            ->where('recovery_status', 'pending')
            ->with('expense')
            ->get();

        return view('livewire.cases.case-billing-form', [
            'recoverableExpenses' => $recoverableExpenses
        ]);
    }

    /**
     * Modal preferences
     */
    public static function modalMaxWidth(): string
    {
        return '4xl';
    }
}
