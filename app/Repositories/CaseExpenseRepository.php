<?php

namespace App\Repositories;

use App\Models\CaseExpense;
use App\Models\LegalCase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CaseExpenseRepository
{
    /**
     * Create a new case expense allocation.
     */
    public function create(array $data): CaseExpense
    {
        return CaseExpense::create($data);
    }

    /**
     * Get allocations for a specific case with eager loaded expenses.
     */
    public function byCase(int $caseId): Collection
    {
        return CaseExpense::where('case_id', $caseId)
            ->with(['expense.category', 'createdBy'])
            ->latest()
            ->get();
    }

    /**
     * Get summary metrics for a case.
     */
    public function profitabilitySummary(LegalCase $case): array
    {
        return $case->profitability();
    }

    /**
     * Get list of recoverable expenses for a case.
     */
    public function recoverableExpenses(int $caseId): Collection
    {
        return CaseExpense::where('case_id', $caseId)
            ->recoverable()
            ->with('expense')
            ->get();
    }

    /**
     * Get expense timeline for a case (grouped by month).
     */
    public function expensesTimeline(int $caseId): array
    {
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $dateFormat = $isSqlite 
            ? "strftime('%Y-%m', expenses.expense_date)" 
            : "DATE_FORMAT(expenses.expense_date, '%Y-%m')";

        return CaseExpense::where('case_id', $caseId)
            ->join('expenses', 'case_expenses.expense_id', '=', 'expenses.id')
            ->select(
                DB::raw("{$dateFormat} as month"),
                DB::raw("SUM(case_expenses.allocated_amount) as total")
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();
    }

    /**
     * Get category breakdown using DB-level aggregation.
     */
    public function categoryBreakdown(int $caseId): Collection
    {
        return DB::table('case_expenses')
            ->join('expenses', 'case_expenses.expense_id', '=', 'expenses.id')
            ->join('expense_categories', 'expenses.category_id', '=', 'expense_categories.id')
            ->where('case_expenses.case_id', $caseId)
            ->whereNull('case_expenses.deleted_at')
            ->select('expense_categories.name', DB::raw('SUM(case_expenses.allocated_amount) as total'))
            ->groupBy('expense_categories.name')
            ->get();
    }
}
