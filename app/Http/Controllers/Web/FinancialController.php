<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;

class FinancialController extends Controller
{
    /**
     * Financial hub workspace — aggregates KPI data for the landing page.
     * Does NOT alter existing InvoiceController logic.
     */
    public function workspace()
    {
        // Total amount billed (tenant-scoped via BelongsToTenant global scope)
        $totalInvoiced = Invoice::sum('total_amount');

        // Total collected = sum of all payments linked to this tenant's invoices
        $tenantInvoiceIds = Invoice::pluck('id');
        $totalCollected   = Payment::whereIn('invoice_id', $tenantInvoiceIds)->sum('amount');

        $totalOutstanding = max(0, (float) $totalInvoiced - (float) $totalCollected);

        return view('financial.workspace', compact(
            'totalInvoiced',
            'totalCollected',
            'totalOutstanding'
        ));
    }

    /**
     * Outcomes page — placeholder for future expense tracking module.
     */
    public function outcomes()
    {
        return view('financial.outcomes');
    }

    /**
     * Reports page — placeholder for future financial analytics module.
     */
    public function reports()
    {
        return view('financial.reports');
    }
}
