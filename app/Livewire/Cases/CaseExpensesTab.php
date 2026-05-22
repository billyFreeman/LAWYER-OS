<?php

namespace App\Livewire\Cases;

use App\Models\CaseExpense;
use App\Models\Expense;
use App\Models\LegalCase;
use App\Services\CaseExpenseService;
use App\Repositories\CaseExpenseRepository;
use Livewire\Component;
use Livewire\WithPagination;

class CaseExpensesTab extends Component
{
    use WithPagination;

    public int $caseId;
    public ?LegalCase $case;

    // Filters
    public string $search = '';
    public string $recoveryStatus = '';
    public bool   $recoverableOnly = false;

    // Modals
    public bool $showAllocationModal = false;
    public bool $showNewExpenseModal = false;

    // Allocation Form (Flow B)
    public ?int  $selectedExpenseId = null;
    public float $allocationAmount = 0;
    public bool  $allocationIsRecoverable = false;
    public string $allocationNotes = '';

    // New Expense Form (Flow A)
    public string $newTitle = '';
    public float  $newAmount = 0;
    public string $newCategoryId = '';
    public string $newDate = '';
    public string $newPaymentMethod = 'bank_transfer';
    public bool   $newIsRecoverable = false;

    public function mount(int $caseId): void
    {
        $this->caseId = $caseId;
        $this->case   = LegalCase::findOrFail($caseId);
        $this->authorize('view', $this->case);
        
        $this->newDate = now()->format('Y-m-d');
    }

    public function openNewExpenseModal(): void
    {
        $this->resetValidation();
        $this->reset(['newTitle', 'newAmount', 'newCategoryId', 'newIsRecoverable']);
        $this->newDate = now()->format('Y-m-d');
        $this->newPaymentMethod = 'bank_transfer';
        $this->showNewExpenseModal = true;
    }

    public function openAllocationModal(): void
    {
        $this->resetValidation();
        $this->reset(['selectedExpenseId', 'allocationAmount', 'allocationIsRecoverable', 'allocationNotes']);
        $this->showAllocationModal = true;
    }

    public function updatedSelectedExpenseId($id): void
    {
        if ($id) {
            $expense = Expense::find($id);
            if ($expense) {
                $this->allocationAmount = (float) $expense->remainingUnallocatedAmount();
            }
        }
    }

    public function allocateExisting(CaseExpenseService $service): void
    {
        $this->authorize('create', CaseExpense::class);

        $expense = Expense::findOrFail($this->selectedExpenseId);
        
        try {
            $service->allocateExpenseToCase(
                $expense,
                $this->case,
                $this->allocationAmount,
                $this->allocationIsRecoverable,
                $this->allocationNotes
            );

            $this->reset(['showAllocationModal', 'selectedExpenseId', 'allocationAmount', 'allocationIsRecoverable', 'allocationNotes']);
            session()->flash('success', __('expenses.allocated_success') ?? 'Expense allocated successfully');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function createAndAllocate(CaseExpenseService $service): void
    {
        try {
            $this->authorize('create', CaseExpense::class);

            $this->validate([
                'newTitle'      => 'required|string|max:255',
                'newAmount'     => 'required|numeric|min:0.01',
                'newCategoryId' => 'required|exists:expense_categories,id',
                'newDate'       => 'required|date',
            ]);

            $this->dispatch('swal:alert', ['type' => 'info', 'message' => 'Processing...']);
            
            $expenseData = [
                'title'          => $this->newTitle,
                'amount'         => $this->newAmount,
                'category_id'    => $this->newCategoryId,
                'expense_date'   => $this->newDate,
                'payment_method' => $this->newPaymentMethod,
                'status'         => \App\Enums\ExpenseStatus::Paid,
            ];

            $service->createAndAllocateExpense(
                $expenseData,
                $this->case,
                $this->newIsRecoverable
            );

            $this->reset(['showNewExpenseModal', 'newTitle', 'newAmount', 'newCategoryId', 'newIsRecoverable']);
            $this->newDate = now()->format('Y-m-d');
            
            session()->flash('success', __('expenses.created_allocated_success') ?? 'Expense created and allocated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            session()->flash('error', 'You are not authorized to create expenses.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function deleteAllocation(int $id, CaseExpenseService $service): void
    {
        $allocation = CaseExpense::findOrFail($id);
        $this->authorize('delete', $allocation);

        $service->removeAllocation($allocation);
        session()->flash('success', __('expenses.allocation_deleted') ?? 'Allocation removed');
    }

    public function updateStatus(int $id, string $status, CaseExpenseService $service): void
    {
        $allocation = CaseExpense::findOrFail($id);
        $this->authorize('update', $allocation);

        $service->updateRecoveryStatus($allocation, $status);
    }

    public function render(CaseExpenseRepository $repository, \App\Services\ExpenseService $expenseService): \Illuminate\View\View
    {
        $query = CaseExpense::where('case_id', $this->caseId)
            ->with(['expense.category', 'createdBy']);

        if ($this->recoveryStatus) {
            $query->where('recovery_status', $this->recoveryStatus);
        }

        if ($this->recoverableOnly) {
            $query->recoverable();
        }

        if ($this->search) {
            $query->whereHas('expense', function($q) {
                $q->where('title', 'like', "%{$this->search}%")
                  ->orWhere('vendor_name', 'like', "%{$this->search}%");
            });
        }

        $allocations  = $query->latest()->paginate(10);
        $profitability = $this->case->profitability();
        $summary       = $repository->recoverableExpenses($this->caseId);
        
        // Data for modals
        $unallocatedExpenses = Expense::where('tenant_id', auth()->user()->tenant_id)
            ->whereDoesntHave('caseAllocations', function($q) {
                $q->where('case_id', $this->caseId);
            })
            ->get()
            ->filter(fn($e) => $e->remainingUnallocatedAmount() > 0);

        $categories = \App\Models\ExpenseCategory::where('tenant_id', auth()->user()->tenant_id)->get();

        return view('livewire.cases.case-expenses-tab', compact(
            'allocations', 
            'profitability', 
            'summary', 
            'unallocatedExpenses',
            'categories'
        ));
    }
}
