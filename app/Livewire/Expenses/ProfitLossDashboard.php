<?php

namespace App\Livewire\Expenses;

use App\Services\Billing\FeatureGateService;
use App\Services\ExpenseAnalyticsService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfitLossDashboard extends Component
{
    public int  $selectedYear;
    public string $selectedMonth = ''; // '' = full year view

    private bool $hasAccess = false;

    public function mount(FeatureGateService $featureGate): void
    {
        abort_unless(tenant(), 403, 'A firm/tenant context is required to view analytics.');

        $this->selectedMonth = now()->month;
        $this->selectedYear  = now()->year;

        // Feature gating — check at mount time
        $user   = Auth::user();
        $tenant = $user?->tenant;

        if ($user?->isSuperAdmin()) {
            $this->hasAccess = true;
            return;
        }

        if ($tenant) {
            $featureGate = app(FeatureGateService::class);
            $this->hasAccess = $featureGate->canUseFeature($tenant, 'expense_analytics');
        }
    }

    public function updatedSelectedYear(): void
    {
        // Trigger reactive re-render on year change
    }

    public function updatedSelectedMonth(): void
    {
        // Trigger reactive re-render on month change
    }

    public function render(ExpenseAnalyticsService $analytics): \Illuminate\View\View
    {
        if (!$this->hasAccess) {
            return view('livewire.expenses.profit-loss-upgrade');
        }

        $month = $this->selectedMonth !== '' ? (int) $this->selectedMonth : null;

        $profitLoss        = $analytics->profitLoss($this->selectedYear, $month);
        $cashFlow          = $analytics->cashFlow($this->selectedYear, $month);
        $monthlyTrend      = $analytics->monthlyTrend($this->selectedYear);
        $periodFrom        = $month
            ? now()->setYear($this->selectedYear)->setMonth($month)->startOfMonth()->format('Y-m-d')
            : "{$this->selectedYear}-01-01";
        $periodTo          = $month
            ? now()->setYear($this->selectedYear)->setMonth($month)->endOfMonth()->format('Y-m-d')
            : "{$this->selectedYear}-12-31";
        $categoryBreakdown = $analytics->categoryBreakdown($periodFrom, $periodTo);

        // For CSS chart — compute percentage relative to max bar value
        $maxBar = collect($monthlyTrend)->max(fn ($m) => max($m['revenue'], $m['expenses']));

        $years = range(now()->year, now()->year - 4);

        return view('livewire.expenses.profit-loss-dashboard', compact(
            'profitLoss',
            'cashFlow',
            'monthlyTrend',
            'categoryBreakdown',
            'maxBar',
            'years'
        ));
    }
}
