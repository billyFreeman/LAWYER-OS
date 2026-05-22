<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InvoiceController extends BaseController
{
    public function __construct(protected InvoiceService $service) {}

    // ─────────────────────────────────────────────
    // GET /api/v1/invoices
    // ─────────────────────────────────────────────

    /**
     * List invoices with optional filters.
     *
     * Query params: status, client_id, issue_from, issue_to, due_from, due_to
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Invoice::class);

        $paginated = InvoiceResource::collection(
            $this->service->list($request->only([
                'status',
                'client_id',
                'issue_from',
                'issue_to',
                'due_from',
                'due_to',
            ]))
        )->response()->getData(true);

        return $this->successResponse($paginated, 'Invoices retrieved successfully');
    }

    // ─────────────────────────────────────────────
    // POST /api/v1/invoices
    // ─────────────────────────────────────────────

    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        $this->authorize('create', Invoice::class);

        $invoice = $this->service->create($request->validated());

        return $this->successResponse(
            new InvoiceResource($invoice),
            'Invoice created successfully',
            201
        );
    }

    // ─────────────────────────────────────────────
    // GET /api/v1/invoices/{invoice}
    // ─────────────────────────────────────────────

    public function show(Invoice $invoice): JsonResponse
    {
        $this->authorize('view', $invoice);

        return $this->successResponse(
            new InvoiceResource($invoice->loadMissing(['client', 'items', 'legalCase'])),
            'Invoice retrieved successfully'
        );
    }

    // ─────────────────────────────────────────────
    // PUT /api/v1/invoices/{invoice}
    // ─────────────────────────────────────────────

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): JsonResponse
    {
        $this->authorize('update', $invoice);

        $updated = $this->service->update($invoice, $request->validated());

        return $this->successResponse(
            new InvoiceResource($updated),
            'Invoice updated successfully'
        );
    }

    // ─────────────────────────────────────────────
    // DELETE /api/v1/invoices/{invoice}
    // ─────────────────────────────────────────────

    public function destroy(Invoice $invoice): Response
    {
        $this->authorize('delete', $invoice);

        $this->service->delete($invoice);

        return response()->noContent();
    }

    // ─────────────────────────────────────────────
    // POST /api/v1/invoices/{invoice}/send
    // ─────────────────────────────────────────────

    public function send(Invoice $invoice): JsonResponse
    {
        $this->authorize('send', $invoice);

        $sent = $this->service->send($invoice);

        return $this->successResponse(
            new InvoiceResource($sent),
            'Invoice sent successfully'
        );
    }

    // ─────────────────────────────────────────────
    // POST /api/v1/invoices/{invoice}/mark-paid
    // ─────────────────────────────────────────────

    public function markPaid(Invoice $invoice): JsonResponse
    {
        $this->authorize('markPaid', $invoice);

        $paid = $this->service->markPaid($invoice);

        return $this->successResponse(
            new InvoiceResource($paid),
            'Invoice marked as paid'
        );
    }

    // ─────────────────────────────────────────────
    // GET /api/v1/invoices/{invoice}/pdf-url
    // ─────────────────────────────────────────────

    public function pdfUrl(Invoice $invoice): JsonResponse
    {
        $this->authorize('view', $invoice);

        return $this->successResponse(
            ['url' => $this->service->generatePDFUrl($invoice)],
            'PDF URL generated'
        );
    }
}
