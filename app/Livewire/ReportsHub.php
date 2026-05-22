<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\LegalCase;
use App\Models\Hearing;
use App\Models\Document;
use App\Models\AIDecisionAudit;

class ReportsHub extends Component
{
    public string $timeframe = 'all'; // all, month, year

    public function render()
    {
        $tenantId = auth()->user()->tenant_id;

        // Base Queries scoped by tenant_id for strict security & multi-tenancy
        $invoicesQuery = Invoice::where('tenant_id', $tenantId);
        $paymentsQuery = Payment::where('tenant_id', $tenantId);
        $expensesQuery = Expense::where('tenant_id', $tenantId);
        $casesQuery = LegalCase::where('tenant_id', $tenantId);
        $hearingsQuery = Hearing::where('tenant_id', $tenantId);
        $docsQuery = Document::where('tenant_id', $tenantId);
        $auditsQuery = AIDecisionAudit::where('tenant_id', $tenantId);

        // Apply Timeframe Filters if applicable
        if ($this->timeframe === 'month') {
            $invoicesQuery->where('created_at', '>=', now()->startOfMonth());
            $paymentsQuery->where('created_at', '>=', now()->startOfMonth());
            $expensesQuery->where('created_at', '>=', now()->startOfMonth());
            $casesQuery->where('created_at', '>=', now()->startOfMonth());
            $hearingsQuery->where('created_at', '>=', now()->startOfMonth());
            $docsQuery->where('created_at', '>=', now()->startOfMonth());
            $auditsQuery->where('created_at', '>=', now()->startOfMonth());
        } elseif ($this->timeframe === 'year') {
            $invoicesQuery->where('created_at', '>=', now()->startOfYear());
            $paymentsQuery->where('created_at', '>=', now()->startOfYear());
            $expensesQuery->where('created_at', '>=', now()->startOfYear());
            $casesQuery->where('created_at', '>=', now()->startOfYear());
            $hearingsQuery->where('created_at', '>=', now()->startOfYear());
            $docsQuery->where('created_at', '>=', now()->startOfYear());
            $auditsQuery->where('created_at', '>=', now()->startOfYear());
        }

        // Financial Math
        $totalInvoiced = $invoicesQuery->sum('total_amount');
        $totalCollected = $paymentsQuery->sum('amount');
        $totalExpenses = $expensesQuery->sum('amount');
        $netProfit = $totalCollected - $totalExpenses;

        $invoicesList = $invoicesQuery->get();
        $totalOutstanding = $invoicesList->sum(function ($invoice) {
            return $invoice->remaining_amount;
        });

        // Case Distributions
        $totalCases = $casesQuery->count();
        $activeCases = (clone $casesQuery)->where('status', 'active')->count();
        $closedCases = (clone $casesQuery)->where('status', 'closed')->count();
        $otherCases = $totalCases - ($activeCases + $closedCases);

        // Hearings count
        $totalHearings = $hearingsQuery->count();

        // AI Intelligence Telemetry
        $totalDocs = $docsQuery->count();
        $aiDocsGenerated = (clone $docsQuery)->where('is_generated', true)->count();
        $ocrScansCompleted = (clone $docsQuery)->where('ocr_status', 'completed')->count();
        $aiAuditsCount = $auditsQuery->count();

        // E-signatures and confidence metrics
        $highConfidenceScans = (clone $docsQuery)->where('ai_confidence_score', '>=', 0.85)->count();

        return view('livewire.reports-hub', [
            'totalInvoiced' => $totalInvoiced,
            'totalCollected' => $totalCollected,
            'totalExpenses' => $totalExpenses,
            'totalOutstanding' => $totalOutstanding,
            'netProfit' => $netProfit,
            
            'totalCases' => $totalCases,
            'activeCases' => $activeCases,
            'closedCases' => $closedCases,
            'otherCases' => $otherCases,
            'totalHearings' => $totalHearings,

            'totalDocs' => $totalDocs,
            'aiDocsGenerated' => $aiDocsGenerated,
            'ocrScansCompleted' => $ocrScansCompleted,
            'aiAuditsCount' => $aiAuditsCount,
            'highConfidenceScans' => $highConfidenceScans,
        ])->layout('layouts.app');
    }
}
