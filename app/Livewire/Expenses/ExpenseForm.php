<?php

namespace App\Livewire\Expenses;

use App\Enums\ExpensePaymentMethod;
use App\Enums\ExpenseStatus;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Models\Expense;
use App\Services\ExpenseService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class ExpenseForm extends Component
{
    use WithFileUploads;

    // ── Mode ─────────────────────────────────────────────
    public ?int $expenseId = null;

    // ── Form fields ───────────────────────────────────────
    public string  $title            = '';
    public string  $description      = '';
    public string  $amount           = '';
    public string  $currency         = 'MAD';
    public string  $expenseDate      = '';
    public string  $categoryId       = '';
    public string  $paymentMethod    = '';
    public string  $vendorName       = '';
    public string  $status           = 'pending';
    public bool    $isTaxDeductible  = false;

    // ── Receipt ───────────────────────────────────────────
    public $receipt         = null;   // Livewire temp upload
    public ?string $existingReceiptPath = null;

    // ── Mount ─────────────────────────────────────────────
    public function mount(?int $expenseId = null): void
    {
        abort_unless(tenant(), 403, 'A firm/tenant context is required to manage expenses.');

        $this->expenseId = $expenseId;

        if ($expenseId) {
            $expense = Expense::with(['category'])->findOrFail($expenseId);
            $this->authorize('update', $expense);
            $this->fill([
                'title'           => $expense->title,
                'description'     => $expense->description ?? '',
                'amount'          => (string) $expense->amount,
                'currency'        => $expense->currency,
                'expenseDate'     => $expense->expense_date?->format('Y-m-d') ?? '',
                'categoryId'      => (string) ($expense->category_id ?? ''),
                'paymentMethod'   => $expense->payment_method?->value ?? '',
                'vendorName'      => $expense->vendor_name ?? '',
                'status'          => $expense->status?->value ?? 'pending',
                'isTaxDeductible' => $expense->is_tax_deductible,
            ]);
            $this->existingReceiptPath = $expense->receipt_path;
        } else {
            $this->authorize('create', Expense::class);
            $this->expenseDate = now()->format('Y-m-d');
        }
    }

    // ── Validation ────────────────────────────────────────

    /**
     * Rules pulled from FormRequests — DRY, single source of truth.
     */
    protected function validationRules(): array
    {
        $request = $this->expenseId
            ? app(UpdateExpenseRequest::class)
            : app(StoreExpenseRequest::class);

        // Map Livewire camelCase properties to snake_case request rules
        return collect($request->rules())->mapWithKeys(fn ($rules, $key) => [
            lcfirst(str_replace('_', '', ucwords($key, '_'))) => $rules,
        ])->toArray();
    }

    public function save(ExpenseService $service): void
    {
        // Remap camelCase → snake_case for validation
        $data = $this->validate([
            'title'           => ['required', 'string', 'max:255'],
            'description'     => ['nullable', 'string', 'max:2000'],
            'amount'          => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'currency'        => ['nullable', 'string', 'max:10'],
            'expenseDate'     => ['required', 'date', 'before_or_equal:today'],
            'categoryId'      => ['nullable', 'integer', 'exists:expense_categories,id'],
            'paymentMethod'   => ['nullable', \Illuminate\Validation\Rule::in(ExpensePaymentMethod::values())],
            'vendorName'      => ['nullable', 'string', 'max:255'],
            'status'          => ['required', \Illuminate\Validation\Rule::in(ExpenseStatus::values())],
            'isTaxDeductible' => ['boolean'],
            'receipt'         => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,webp', 'max:5120'],
        ]);

        // Normalize to snake_case for the service layer
        $payload = [
            'title'             => $data['title'],
            'description'       => $data['description'] ?? null,
            'amount'            => $data['amount'],
            'currency'          => $data['currency'] ?? 'MAD',
            'expense_date'      => $data['expenseDate'],
            'category_id'       => $data['categoryId'] ?? null,
            'payment_method'    => $data['paymentMethod'] ?? null,
            'vendor_name'       => $data['vendorName'] ?? null,
            'status'            => $data['status'],
            'is_tax_deductible' => $data['isTaxDeductible'] ?? false,
        ];

        // In Livewire 3, TemporaryUploadedFile extends UploadedFile directly — no conversion needed.
        $receiptFile = $this->receipt instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile
            ? $this->receipt
            : null;

        if ($this->expenseId) {
            $expense = Expense::findOrFail($this->expenseId);
            $this->authorize('update', $expense);
            $service->update($expense, $payload, $receiptFile);
            session()->flash('success', __('expenses.flash.updated'));
        } else {
            $this->authorize('create', Expense::class);
            $service->create($payload, $receiptFile);
            session()->flash('success', __('expenses.flash.created'));
        }

        $this->dispatch('expenseSaved');
        $this->redirectRoute('financial.outcomes', ['locale' => app()->getLocale()]);
    }

    public function removeExistingReceipt(ExpenseService $service): void
    {
        if ($this->expenseId) {
            $expense = Expense::findOrFail($this->expenseId);
            $this->authorize('update', $expense);
            $service->deleteReceipt($expense);
            $this->existingReceiptPath = null;
        }
    }

    public function render(ExpenseService $service): \Illuminate\View\View
    {
        $tenantId   = (int) Auth::user()->tenant_id;
        $categories = $service->categories($tenantId);
        $statuses   = ExpenseStatus::cases();
        $methods    = ExpensePaymentMethod::cases();

        return view('livewire.expenses.expense-form', compact(
            'categories', 'statuses', 'methods'
        ));
    }
}
