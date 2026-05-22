<?php

namespace App\Http\Controllers\Web;


use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    use AuthorizesRequests;

    public function __construct(protected InvoiceService $service)
    {
        $this->authorizeResource(Invoice::class, 'invoice');
    }

    /**
     * Display a listing of invoices.
     */
    public function index($locale, Request $request)
    {
        $filters = $request->only(['status', 'client', 'from', 'to']);
        $invoices = $this->service->list($filters);

        return view('invoices.index', compact('invoices', 'filters'));
    }

    /**
     * Show the form for creating a new invoice.
     */
    public function create($locale)
    {
        $clients = \App\Models\Client::orderBy('name')->get();
        $cases = \App\Models\LegalCase::orderBy('title')->get();
        
        return view('invoices.create', compact('clients', 'cases'));
    }

    /**
     * Store a newly created invoice in storage.
     */
    public function store($locale, Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'legal_case_id' => 'nullable|exists:cases,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $invoice = $this->service->createWithItems($validated, $validated['items']);

        return redirect()->route('invoices.show', ['locale' => $locale, 'invoice' => $invoice->id])
            ->with('success', __('invoices.flash.created'));
    }

    /**
     * Display the specified invoice.
     */
    public function show($locale, Invoice $invoice)
    {
        $invoice->load(['client', 'legalCase', 'items']);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified invoice.
     */
    public function edit($locale, Invoice $invoice)
    {
        if ($invoice->status->value !== 'draft') {
            return back()->with('error', __('invoices.flash.error_edit_status'));
        }

        $invoice->load('items');
        $clients = \App\Models\Client::orderBy('name')->get();
        $cases = \App\Models\LegalCase::orderBy('title')->get();

        return view('invoices.edit', compact('invoice', 'clients', 'cases'));
    }

    /**
     * Update the specified invoice in storage.
     */
    public function update($locale, Request $request, Invoice $invoice)
    {
        if ($invoice->status->value !== 'draft') {
            return back()->with('error', __('invoices.flash.error_edit_status'));
        }

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'legal_case_id' => 'nullable|exists:cases,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|exists:invoice_items,id',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $this->service->updateWithItems($invoice, $validated, $validated['items']);

        return redirect()->route('invoices.show', ['locale' => $locale, 'invoice' => $invoice->id])
            ->with('success', __('invoices.flash.updated'));
    }

    /**
     * Download the invoice as PDF.
     */
    public function downloadPdf($locale, Invoice $invoice, \App\Services\InvoicePdfService $pdfService)
    {
        $this->authorize('view', $invoice);
        return $pdfService->download($invoice);
    }

    /**
     * Stream the invoice PDF in browser.
     */
    public function streamPdf($locale, Invoice $invoice, \App\Services\InvoicePdfService $pdfService)
    {
        $this->authorize('view', $invoice);
        return $pdfService->stream($invoice);
    }

    /**
     * Transition invoice from draft → sent.
     */
    public function send($locale, Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $this->service->send($invoice);

        return back()->with('success', __('invoices.flash.sent'));
    }

    /**
     * Transition invoice from sent|overdue → paid.
     */
    public function markPaid($locale, Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $this->service->markPaid($invoice);

        return back()->with('success', __('invoices.flash.marked_paid'));
    }

    /**
     * Remove the specified invoice from storage.
     */
    public function destroy($locale, Invoice $invoice)
    {
        if ($invoice->status->value !== 'draft') {
            return back()->with('error', __('invoices.flash.error_delete_status'));
        }

        $this->service->delete($invoice);

        return redirect()->route('invoices.index', ['locale' => app()->getLocale()])
            ->with('success', __('invoices.flash.deleted'));
    }
}
