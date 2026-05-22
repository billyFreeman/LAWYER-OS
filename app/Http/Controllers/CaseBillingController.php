<?php

namespace App\Http\Controllers;

use App\Models\CaseBilling;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CaseBillingController extends Controller
{
    /**
     * Download the invoice as a PDF.
     */
    public function downloadPdf($locale, CaseBilling $billing)
    {
        $this->authorize('view', $billing);

        $billing->load(['items', 'payments', 'client', 'case']);

        $pdf = Pdf::loadView('pdf.billing-invoice', [
            'billing' => $billing,
            'client' => $billing->client,
            'case' => $billing->case,
            'tenant' => auth()->user()->tenant,
        ]);

        return $pdf->download("Invoice_{$billing->invoice_number}.pdf");
    }

    /**
     * View the invoice (e.g. for HTML preview).
     */
    public function show($locale, CaseBilling $billing)
    {
        $this->authorize('view', $billing);

        $billing->load(['items', 'payments', 'client', 'case']);

        return view('pdf.billing-invoice', [
            'billing' => $billing,
            'client' => $billing->client,
            'case' => $billing->case,
            'tenant' => auth()->user()->tenant,
        ]);
    }
}
