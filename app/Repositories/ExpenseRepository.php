<?php

namespace App\Repositories;

use App\Models\Expense;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ExpenseRepository extends BaseRepository
{
    public function __construct(Expense $model)
    {
        parent::__construct($model);
    }

    /**
     * Paginated filtered list with eager-loaded relations.
     * All queries are already tenant-scoped via BelongsToTenant global scope.
     *
     * Filters:
     *  - search       : string (matches title or vendor_name)
     *  - status       : paid|pending|reimbursed
     *  - category_id  : int
     *  - date_from    : Y-m-d
     *  - date_to      : Y-m-d
     */
    public function filter(array $filters = []): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->with(['category', 'createdBy'])
            ->when(
                $filters['search'] ?? null,
                fn ($q, $s) => $q->where(function ($q2) use ($s) {
                    $q2->where('title', 'like', "%{$s}%")
                       ->orWhere('vendor_name', 'like', "%{$s}%");
                })
            )
            ->when($filters['status']      ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['category_id'] ?? null, fn ($q, $v) => $q->where('category_id', $v))
            ->when($filters['date_from']   ?? null, fn ($q, $v) => $q->whereDate('expense_date', '>=', $v))
            ->when($filters['date_to']     ?? null, fn ($q, $v) => $q->whereDate('expense_date', '<=', $v))
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->paginate(20);
    }

    /**
     * Total expense amount for a given month/year — DB-level aggregation, no collection loading.
     */
    public function monthlyTotal(int $year, int $month): float
    {
        return (float) $this->model->newQuery()
            ->whereYear('expense_date', $year)
            ->whereMonth('expense_date', $month)
            ->sum('amount');
    }

    /**
     * Yearly total broken down by month — returns array[1..12] => float.
     */
    public function yearlyBreakdown(int $year): array
    {
        $isSqlite = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'sqlite';
        $monthSelector = $isSqlite ? "strftime('%m', expense_date)" : "MONTH(expense_date)";

        $rows = $this->model->newQuery()
            ->selectRaw("{$monthSelector} as month, SUM(amount) as total")
            ->whereYear('expense_date', $year)
            ->groupByRaw($monthSelector)
            ->pluck('total', 'month')
            ->toArray();

        $result = [];
        for ($m = 1; $m <= 12; $m++) {
            // SQLite returns strings like '01', so cast to int
            $sqliteKey = str_pad($m, 2, '0', STR_PAD_LEFT);
            $val = $rows[$m] ?? $rows[$sqliteKey] ?? 0;
            $result[$m] = (float) $val;
        }
        return $result;
    }

    /**
     * Category breakdown for a date range — DB aggregation only.
     * Returns collection of {category_id, name, color, icon, total, count}.
     */
    public function categoryBreakdown(string $from, string $to): Collection
    {
        return $this->model->newQuery()
            ->selectRaw('
                expenses.category_id,
                expense_categories.name,
                expense_categories.color,
                expense_categories.icon,
                SUM(expenses.amount) as total,
                COUNT(expenses.id) as count
            ')
            ->leftJoin('expense_categories', 'expenses.category_id', '=', 'expense_categories.id')
            ->whereDate('expense_date', '>=', $from)
            ->whereDate('expense_date', '<=', $to)
            ->groupBy('expenses.category_id', 'expense_categories.name', 'expense_categories.color', 'expense_categories.icon')
            ->orderByDesc('total')
            ->get();
    }

    /**
     * Summary totals by status — single query.
     * Returns array: ['total' => x, 'paid' => x, 'pending' => x, 'reimbursed' => x]
     */
    public function statusSummary(): array
    {
        $rows = $this->model->newQuery()
            ->selectRaw('status, SUM(amount) as total, COUNT(id) as count')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return [
            'total'      => (float) $this->model->newQuery()->sum('amount'),
            'paid'       => (float) ($rows['paid']->total ?? 0),
            'pending'    => (float) ($rows['pending']->total ?? 0),
            'reimbursed' => (float) ($rows['reimbursed']->total ?? 0),
            'count'      => (int)   $this->model->newQuery()->count(),
        ];
    }

    /**
     * Tax-deductible total for a year.
     */
    public function taxDeductibleTotal(int $year): float
    {
        return (float) $this->model->newQuery()
            ->whereYear('expense_date', $year)
            ->where('is_tax_deductible', true)
            ->sum('amount');
    }
}
