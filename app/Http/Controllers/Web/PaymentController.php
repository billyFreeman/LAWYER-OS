<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\InvoiceService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected InvoiceService $invoiceService) {}

    /**
     * Store a newly created payment in storage.
     */
    public function store(Request $request, $locale, Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:cash,bank_transfer,cheque',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            $this->invoiceService->addPayment($invoice, $validated);
            return back()->with('success', __('invoices.flash.updated'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified payment from storage.
     */
    public function destroy($locale, Invoice $invoice, Payment $payment)
    {
        $this->authorize('update', $invoice);
        
        // Ensure payment belongs to invoice
        abort_if($payment->invoice_id !== $invoice->id, 403);

        $this->invoiceService->deletePayment($payment);

        return back()->with('success', __('invoices.flash.updated'));
    }
}
