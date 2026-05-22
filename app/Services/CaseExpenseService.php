<?php

namespace App\Services;

use App\Models\CaseExpense;
use App\Models\Expense;
use App\Models\LegalCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CaseExpenseService
{
    /**
     * Allocate an existing expense to a legal case.
     */
    public function allocateExpenseToCase(Expense $expense, LegalCase $case, float $amount, bool $isRecoverable = false, ?string $notes = null): CaseExpense
    {
        return DB::transaction(function () use ($expense, $case, $amount, $isRecoverable, $notes) {
            // 1. Validation: Tenant Isolation
            if ($expense->tenant_id !== $case->tenant_id) {
                throw new \Exception("Cross-tenant allocation is forbidden.");
            }

            // 2. Validation: Prevent over-allocation
            $remaining = $expense->remainingUnallocatedAmount();
            if ($amount > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => ["Insufficient remaining amount for allocation. Available: {$remaining}"]
                ]);
            }

            // 3. Create Allocation
            return CaseExpense::create([
                'tenant_id'        => $expense->tenant_id,
                'case_id'          => $case->id,
                'expense_id'       => $expense->id,
                'allocated_amount' => $amount,
                'is_recoverable'   => $isRecoverable,
                'recovery_status'  => $isRecoverable ? 'pending' : 'waived',
                'notes'            => $notes,
                'created_by'       => auth()->id(),
            ]);
        });
    }

    /**
     * Flow A: Create a new expense and immediately allocate it to a case.
     */
    public function createAndAllocateExpense(array $expenseData, LegalCase $case, bool $isRecoverable = false): CaseExpense
    {
        return DB::transaction(function () use ($expenseData, $case, $isRecoverable) {
            // Ensure tenant isolation
            $expenseData['tenant_id'] = $case->tenant_id;
            $expenseData['created_by'] = auth()->id();

            // Create base expense
            $expense = Expense::create($expenseData);

            // Allocate full amount to this case
            return $this->allocateExpenseToCase(
                $expense, 
                $case, 
                $expense->amount, 
                $isRecoverable, 
                $expense->description
            );
        });
    }

    /**
     * Remove an allocation.
     */
    public function removeAllocation(CaseExpense $allocation): bool
    {
        return DB::transaction(function () use ($allocation) {
            return $allocation->delete();
        });
    }

    /**
     * Update recovery status.
     */
    public function updateRecoveryStatus(CaseExpense $allocation, string $status, ?float $recoveredAmount = null): bool
    {
        return $allocation->update([
            'recovery_status'    => $status,
            'recoverable_amount' => $recoveredAmount ?? $allocation->recoverable_amount,
        ]);
    }

    /**
     * Get case profitability data.
     */
    public function calculateCaseProfitability(LegalCase $case): array
    {
        return $case->profitability();
    }

    /**
     * Get category breakdown for a case.
     */
    public function caseExpenseBreakdown(LegalCase $case): array
    {
        return $case->caseExpenses()
            ->with('expense.category')
            ->get()
            ->groupBy(fn($ce) => $ce->expense->category->name ?? 'Uncategorized')
            ->map(fn($group) => $group->sum('allocated_amount'))
            ->toArray();
    }

    /**
     * Get recoverable costs summary.
     */
    public function recoverableSummary(LegalCase $case): array
    {
        return [
            'total_recoverable' => $case->recoverableExpenses(),
            'total_recovered'   => $case->recoveredExpenses(),
            'pending_recovery'  => $case->caseExpenses()->where('recovery_status', 'pending')->sum('allocated_amount'),
        ];
    }
}
