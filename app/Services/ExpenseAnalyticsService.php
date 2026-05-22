<?php

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Repositories\ExpenseRepository;
use Illuminate\Support\Facades\Cache;

class ExpenseAnalyticsService extends BaseService
{
    public function __construct(protected ExpenseRepository $expenseRepo) {}

    // ─────────────────────────────────────────────
    // Profit / Loss
    // ─────────────────────────────────────────────

    /**
     * Core P&L calculation for a given period.
     *
     * Revenue: READ-ONLY from existing Invoice/Payment models.
     *          Only "paid" invoices count as realized revenue.
     *          NEVER writes to invoices table.
     *
     * Expenses: from expenses table (this bounded context only).
     *
     * Returns array:
     *   revenue      float  — sum of payments received on paid/partially paid invoices
     *   expenses     float  — sum of expenses in period
     *   net_profit   float  — revenue - expenses
     *   margin_pct   float  — (net_profit / revenue) * 100, 0 if no revenue
     *   tax_deductible float — expenses marked as deductible
     */
    public function profitLoss(int $year, ?int $month = null): array
    {
        $tenantId = tenant();
        $version  = $this->getCacheVersion((int) $tenantId);
        $cacheKey = "analytics.pl.{$year}.{$month}.{$tenantId}.v{$version}";

        return Cache::remember($cacheKey, 300, function () use ($year, $month) {
            $revenue  = $this->calculateRevenue($year, $month);
            $expenses = $this->calculateExpenses($year, $month);
            $netProfit = $revenue - $expenses;

            return [
                'revenue'       => round($revenue, 2),
                'expenses'      => round($expenses, 2),
                'net_profit'    => round($netProfit, 2),
                'margin_pct'    => $revenue > 0 ? round(($netProfit / $revenue) * 100, 1) : 0,
                'tax_deductible'=> round($this->taxDeductibleForPeriod($year, $month), 2),
                'year'          => $year,
                'month'         => $month,
            ];
        });
    }

    // ─────────────────────────────────────────────
    // Monthly Trend (12-month view)
    // ─────────────────────────────────────────────

    /**
     * Returns month-by-month revenue and expense data for the given year.
     * Used for the CSS bar chart in the dashboard.
     *
     * Returns array[1..12] => ['revenue' => float, 'expenses' => float, 'profit' => float]
     */
    public function monthlyTrend(int $year): array
    {
        $tenantId = tenant();
        $version  = $this->getCacheVersion((int) $tenantId);
        $cacheKey = "analytics.trend.{$year}.{$tenantId}.v{$version}";

        return Cache::remember($cacheKey, 300, function () use ($year) {
            $expensesByMonth = $this->expenseRepo->yearlyBreakdown($year);
            $revenueByMonth  = $this->revenueByMonth($year);

            $trend = [];
            for ($m = 1; $m <= 12; $m++) {
                $rev  = (float) ($revenueByMonth[$m]  ?? 0);
                $exp  = (float) ($expensesByMonth[$m] ?? 0);
                $trend[$m] = [
                    'revenue'  => round($rev, 2),
                    'expenses' => round($exp, 2),
                    'profit'   => round($rev - $exp, 2),
                ];
            }
            return $trend;
        });
    }

    // ─────────────────────────────────────────────
    // Category Breakdown
    // ─────────────────────────────────────────────

    public function categoryBreakdown(string $from, string $to): \Illuminate\Support\Collection
    {
        $tenantId = tenant();
        $version  = $this->getCacheVersion((int) $tenantId);
        $cacheKey = "analytics.cat.{$from}.{$to}.{$tenantId}.v{$version}";

        return Cache::remember($cacheKey, 300, function () use ($from, $to) {
            $rows  = $this->expenseRepo->categoryBreakdown($from, $to);
            $total = $rows->sum('total');

            return $rows->map(function ($row) use ($total) {
                return [
                    'category_id' => $row->category_id,
                    'name'        => $row->name ?? 'Uncategorized',
                    'color'       => $row->color ?? '#64748B',
                    'icon'        => $row->icon  ?? 'category',
                    'total'       => (float) $row->total,
                    'count'       => (int)   $row->count,
                    'percentage'  => $total > 0 ? round(($row->total / $total) * 100, 1) : 0,
                ];
            });
        });
    }

    // ─────────────────────────────────────────────
    // Cash Flow
    // ─────────────────────────────────────────────

    /**
     * Cash flow = revenue collected - expenses paid (in given period).
     * Pending expenses are excluded (not yet cash out).
     */
    public function cashFlow(int $year, ?int $month = null): array
    {
        $tenantId = tenant();
        $version  = $this->getCacheVersion((int) $tenantId);
        $cacheKey = "analytics.cash.{$year}.{$month}.{$tenantId}.v{$version}";

        return Cache::remember($cacheKey, 300, function () use ($year, $month) {
            $revenue = $this->calculateRevenue($year, $month);

            $cashExpenses = Expense::query()
                ->whereYear('expense_date', $year)
                ->when($month, fn ($q) => $q->whereMonth('expense_date', $month))
                ->where('status', 'paid')
                ->sum('amount');

            $netCash = $revenue - (float) $cashExpenses;

            return [
                'inflow'   => round($revenue, 2),
                'outflow'  => round((float) $cashExpenses, 2),
                'net_cash' => round($netCash, 2),
                'positive' => $netCash >= 0,
            ];
        });
    }

    // ─────────────────────────────────────────────
    // Internal Helpers — Revenue reads Invoice model READ-ONLY
    // ─────────────────────────────────────────────

    /**
     * Revenue = sum of payments received on this tenant's invoices.
     * Uses Payment model (not Invoice.total_amount) for accuracy.
     * NEVER modifies invoice data.
     */
    private function calculateRevenue(int $year, ?int $month): float
    {
        // Get tenant's PAID invoice IDs (global scope applies automatically)
        $invoiceIds = Invoice::where('status', InvoiceStatus::Paid->value)->pluck('id');

        if ($invoiceIds->isEmpty()) {
            return 0.0;
        }

        return (float) Payment::whereIn('invoice_id', $invoiceIds)
            ->whereYear('payment_date', $year)
            ->when($month, fn ($q) => $q->whereMonth('payment_date', $month))
            ->sum('amount');
    }

    /**
     * Total expenses for the period (all statuses count as financial commitments).
     */
    private function calculateExpenses(int $year, ?int $month): float
    {
        return (float) Expense::query()
            ->whereYear('expense_date', $year)
            ->when($month, fn ($q) => $q->whereMonth('expense_date', $month))
            ->sum('amount');
    }

    /**
     * Tax-deductible expenses for the period.
     */
    private function taxDeductibleForPeriod(int $year, ?int $month): float
    {
        return (float) Expense::query()
            ->whereYear('expense_date', $year)
            ->when($month, fn ($q) => $q->whereMonth('expense_date', $month))
            ->where('is_tax_deductible', true)
            ->sum('amount');
    }

    /**
     * Monthly revenue breakdown for a year — DB aggregation only.
     * Returns array[1..12] => float.
     */
    private function revenueByMonth(int $year): array
    {
        $invoiceIds = Invoice::where('status', InvoiceStatus::Paid->value)->pluck('id');

        if ($invoiceIds->isEmpty()) {
            return [];
        }

        $isSqlite = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'sqlite';
        $monthSelector = $isSqlite ? "strftime('%m', payment_date)" : "MONTH(payment_date)";

        $rows = Payment::whereIn('invoice_id', $invoiceIds)
            ->whereYear('payment_date', $year)
            ->selectRaw("{$monthSelector} as month, SUM(amount) as total")
            ->groupByRaw($monthSelector)
            ->pluck('total', 'month')
            ->toArray();

        $result = [];
        for ($m = 1; $m <= 12; $m++) {
            $sqliteKey = str_pad($m, 2, '0', STR_PAD_LEFT);
            $val = $rows[$m] ?? $rows[$sqliteKey] ?? 0;
            $result[$m] = (float) $val;
        }
        return $result;
    }

    // ─────────────────────────────────────────────
    // Cache Invalidation (Versioning Strategy)
    // ─────────────────────────────────────────────

    /**
     * Gets the current cache version timestamp for a tenant.
     */
    private function getCacheVersion(int $tenantId): int
    {
        return (int) Cache::rememberForever("tenant.{$tenantId}.expense.version", fn () => time());
    }

    /**
     * Instantly invalidates all expense analytics cache for the tenant
     * by bumping the version timestamp. Works with all cache drivers (file, redis, etc).
     */
    public function clearCache(int $tenantId): void
    {
        Cache::forever("tenant.{$tenantId}.expense.version", time());
    }
}
