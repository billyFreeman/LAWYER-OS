<?php

namespace App\Livewire\Expenses;

use App\Services\ExpenseService;
use Livewire\Component;
use Livewire\WithPagination;

class ExpensesIndex extends Component
{
    use WithPagination;

    // ── Filters ──────────────────────────────────────────
    public string  $search      = '';
    public string  $status      = '';
    public string  $categoryId  = '';
    public string  $dateFrom    = '';
    public string  $dateTo      = '';

    // ── Delete confirmation ───────────────────────────────
    public ?int $confirmingDeleteId = null;

    // ── Listeners ────────────────────────────────────────
    protected $listeners = ['expenseSaved' => '$refresh'];

    // ── Reset pagination on filter change ────────────────
    public function updatedSearch():     void { $this->resetPage(); }
    public function updatedStatus():     void { $this->resetPage(); }
    public function updatedCategoryId(): void { $this->resetPage(); }
    public function updatedDateFrom():   void { $this->resetPage(); }
    public function updatedDateTo():     void { $this->resetPage(); }

    public function resetFilters(): void
    {
        $this->reset(['search', 'status', 'categoryId', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    // ── Soft-delete confirmation ──────────────────────────
    public function confirmDelete(int $id): void
    {
        $this->confirmingDeleteId = $id;
    }

    public function mount(): void
    {
        abort_unless(tenant(), 403, 'A firm/tenant context is required to view expenses.');
        $this->authorize('viewAny', \App\Models\Expense::class);
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
    }

    /**
     * All business logic delegated to ExpenseService.
     * Policy enforced via Gate::authorize() inside service consumer chain.
     */
    public function delete(int $id, ExpenseService $service): void
    {
        $expense = \App\Models\Expense::findOrFail($id);
        $this->authorize('delete', $expense);

        $service->delete($expense);

        $this->confirmingDeleteId = null;
        session()->flash('success', __('expenses.flash.deleted'));
    }

    public function render(ExpenseService $service): \Illuminate\View\View
    {
        $filters = [
            'search'      => $this->search,
            'status'      => $this->status      ?: null,
            'category_id' => $this->categoryId  ? (int) $this->categoryId : null,
            'date_from'   => $this->dateFrom    ?: null,
            'date_to'     => $this->dateTo      ?: null,
        ];

        $tenantId   = (int) \Illuminate\Support\Facades\Auth::user()->tenant_id;
        $expenses   = $service->list($filters);
        $summary    = $service->statusSummary();
        $categories = $service->categories($tenantId);
        $statuses   = \App\Enums\ExpenseStatus::cases();

        return view('livewire.expenses.expenses-index', compact(
            'expenses', 'summary', 'categories', 'statuses'
        ));
    }
}
