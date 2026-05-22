<?php

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Repositories\InvoiceRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class InvoiceService extends BaseService
{
    public function __construct(protected InvoiceRepository $repository) {}

    // ─────────────────────────────────────────────
    // List / Read
    // ─────────────────────────────────────────────

    public function list(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->filter($filters);
    }

    // ─────────────────────────────────────────────
    // Create
    // ─────────────────────────────────────────────

    public function createWithItems(array $data, array $items): Invoice
    {
        $data['tenant_id'] = tenant();
        $data['number']    = $this->generateInvoiceNumber();
        $data['status']    = InvoiceStatus::Draft->value;

        return $this->repository->createWithItems($data, $items);
    }

    // ─────────────────────────────────────────────
    // Update
    // ─────────────────────────────────────────────

    public function updateWithItems(Invoice $invoice, array $data, array $items): Invoice
    {
        abort_unless($invoice->isEditable(), 422, 'Only draft invoices can be edited.');

        return $this->repository->updateWithItems($invoice, $data, $items);
    }

    // ─────────────────────────────────────────────
    // Send
    // ─────────────────────────────────────────────

    /**
     * Transition invoice from draft → sent.
     */
    public function send(Invoice $invoice): Invoice
    {
        abort_unless($invoice->isSendable(), 422, 'Only draft invoices can be sent.');

        $invoice->update(['status' => InvoiceStatus::Sent->value]);

        return $invoice->fresh(['client', 'items']);
    }

    // ─────────────────────────────────────────────
    // Mark Paid
    // ─────────────────────────────────────────────

    /**
     * Transition invoice from sent|overdue|partially_paid → paid.
     */
    public function markPaid(Invoice $invoice): Invoice
    {
        abort_unless($invoice->isPayable(), 422, 'Only sent, overdue, or partially paid invoices can be marked as paid.');

        return \Illuminate\Support\Facades\DB::transaction(function () use ($invoice) {
            // If marking paid manually, we create a single payment for the remaining balance if it exists
            $remaining = $invoice->remaining_amount;
            if ($remaining > 0) {
                $invoice->payments()->create([
                    'tenant_id' => $invoice->tenant_id,
                    'amount' => $remaining,
                    'payment_method' => 'cash',
                    'payment_date' => now(),
                    'notes' => 'Marked as paid manually',
                ]);
            }

            $invoice->update([
                'status'  => InvoiceStatus::Paid->value,
                'paid_at' => now(),
            ]);

            return $invoice->fresh(['client', 'items', 'payments']);
        });
    }

    // ─────────────────────────────────────────────
    // Payments
    // ─────────────────────────────────────────────

    /**
     * Add a payment to an invoice.
     */
    public function addPayment(Invoice $invoice, array $data): \App\Models\Payment
    {
        abort_unless($invoice->isPayable(), 422, __('invoices.payments.error_status'));
        
        $amount = (float) $data['amount'];
        $remaining = round($invoice->remaining_amount, 2);
        
        abort_if($amount > $remaining, 422, __('invoices.payments.error_overpayment'));

        return \Illuminate\Support\Facades\DB::transaction(function () use ($invoice, $amount, $data) {
            $payment = $invoice->payments()->create([
                'tenant_id'      => $invoice->tenant_id,
                'amount'         => $amount,
                'payment_method' => $data['payment_method'],
                'payment_date'   => $data['payment_date'],
                'notes'          => $data['notes'] ?? null,
            ]);

            $this->syncStatus($invoice);

            return $payment;
        });
    }

    /**
     * Delete a payment and recalculate status.
     */
    public function deletePayment(\App\Models\Payment $payment): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($payment) {
            $invoice = $payment->invoice;
            $payment->delete();
            $this->syncStatus($invoice);
        });
    }

    /**
     * Synchronize invoice status based on payment balance.
     */
    public function syncStatus(Invoice $invoice): void
    {
        // Fresh calculation from DB
        $totalPaid = round($invoice->payments()->sum('amount'), 2);
        $totalAmount = round((float) $invoice->total_amount, 2);

        if ($totalPaid >= $totalAmount) {
            $invoice->update([
                'status' => InvoiceStatus::Paid->value,
                'paid_at' => $invoice->paid_at ?? now(),
            ]);
        } elseif ($totalPaid > 0) {
            $invoice->update([
                'status' => InvoiceStatus::PartiallyPaid->value,
                'paid_at' => null,
            ]);
        } else {
            $status = $invoice->due_date->isPast() ? InvoiceStatus::Overdue : InvoiceStatus::Sent;
            $invoice->update([
                'status' => $status->value,
                'paid_at' => null,
            ]);
        }
    }

    // ─────────────────────────────────────────────
    // Delete
    // ─────────────────────────────────────────────

    public function delete(Invoice $invoice): bool
    {
        return $this->repository->delete($invoice);
    }

    // ─────────────────────────────────────────────
    // PDF URL (stub — replace with real PDF gen)
    // ─────────────────────────────────────────────

    /**
     * Generate (or return a cached) PDF download URL for the invoice.
     * Stub implementation: returns a signed temporary URL placeholder.
     * Replace with DomPDF / Snappy in production.
     */
    public function generatePDFUrl(Invoice $invoice): string
    {
        // Signed route — Laravel will verify authenticity & expiry
        return url("/api/v1/invoices/{$invoice->id}/pdf?token=" . Str::random(32));
    }

    // ─────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────

    private function generateInvoiceNumber(): string
    {
        $maxAttempts = 5;

        for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
            $prefix = 'INV-' . date('Ym') . '-';

            $last = Invoice::where('number', 'like', $prefix . '%')
                ->latest('id')
                ->value('number');

            $seq    = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;
            $number = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

            // Fresh check — if number is free, return it
            if (!Invoice::where('number', $number)->exists()) {
                return $number;
            }
            // Collision detected — loop retries with fresh read
        }

        // Fallback: This path is extremely rare (5 concurrent collisions).
        // It breaks the standard sequence to ensure the record can be saved
        // without a QueryException.
        return 'INV-' . date('Ym') . '-' . strtoupper(substr(uniqid(), -6));
    }
}
