<?php

namespace App\Services;

use App\Enums\CaseBillingStatus;
use App\Models\CaseBilling;
use App\Models\CaseBillingPayment;
use App\Models\CaseExpense;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CaseBillingService
{
    /**
     * Generate a unique invoice number for a tenant
     */
    public function generateInvoiceNumber(int $tenantId, string $prefix = 'INV'): array
    {
        $year = Carbon::now()->format('Y');
        
        return DB::transaction(function () use ($tenantId, $prefix, $year) {
            $lastBilling = CaseBilling::where('tenant_id', $tenantId)
                ->where('fiscal_year', $year)
                ->orderBy('sequence_number', 'desc')
                ->lockForUpdate()
                ->first();

            $nextSequence = $lastBilling ? $lastBilling->sequence_number + 1 : 1;
            
            // Format: PREFIX-YEAR-SEQUENCE (e.g., INV-2026-00012)
            $formattedSequence = str_pad($nextSequence, 5, '0', STR_PAD_LEFT);
            $invoiceNumber = "{$prefix}-{$year}-{$formattedSequence}";

            return [
                'number' => $invoiceNumber,
                'sequence' => $nextSequence,
                'year' => $year,
                'prefix' => $prefix
            ];
        });
    }

    /**
     * Create a new case billing/invoice
     */
    public function createInvoice(array $data, array $items): CaseBilling
    {
        return DB::transaction(function () use ($data, $items) {
            $numberData = $this->generateInvoiceNumber($data['tenant_id'], $data['prefix'] ?? 'INV');
            
            // Calculate totals first to satisfy NOT NULL constraints on CaseBilling
            $subtotal = collect($items)->sum('total');
            $taxRate = $data['tax_rate'] ?? 0;
            $taxAmount = ($subtotal * $taxRate) / 100;
            $totalAmount = $subtotal + $taxAmount;

            $billing = CaseBilling::create(array_merge($data, [
                'uuid' => (string) Str::uuid(),
                'invoice_number' => $numberData['number'],
                'sequence_number' => $numberData['sequence'],
                'fiscal_year' => $numberData['year'],
                'prefix' => $numberData['prefix'],
                'status' => CaseBillingStatus::Draft,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'balance_due' => $totalAmount,
                'paid_amount' => 0,
            ]));

            \Illuminate\Support\Facades\Log::info('CaseBilling Created', [
                'exists' => $billing->exists,
                'id' => $billing->id,
                'attributes' => $billing->getAttributes(),
            ]);

            if (!$billing->exists || empty($billing->id)) {
                throw new \RuntimeException("Failed to persist billing record.");
            }

            foreach ($items as $item) {
                // Explicitly calculate and set values to avoid any binding issues
                $qty = (float)($item['quantity'] ?? 1);
                $price = (float)($item['unit_price'] ?? 0);
                $itemTotal = $qty * $price;
                
                $billing->items()->create([
                    'billing_id' => $billing->id, // Redundant but safe
                    'type' => $item['type'],
                    'description' => $item['description'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total' => $itemTotal,
                    'related_expense_id' => $item['related_expense_id'] ?? null,
                ]);
                
                if (!empty($item['related_expense_id'])) {
                    $this->syncExpenseRecovery($item['related_expense_id'], $itemTotal);
                }
            }
            \App\Jobs\Calendar\SyncCalendarEventJob::dispatchAfterResponse('billing', $billing->id);
            \App\Jobs\Documents\GenerateInvoicePdfJob::dispatchAfterResponse($billing);

            return $billing;
        });
    }

    /**
     * Register a payment against an invoice
     */
    public function registerPayment(int $billingId, array $paymentData): CaseBillingPayment
    {
        return DB::transaction(function () use ($billingId, $paymentData) {
            $billing = CaseBilling::findOrFail($billingId);
            
            $payment = CaseBillingPayment::create(array_merge($paymentData, [
                'billing_id' => $billingId,
                'payment_reference_uuid' => (string) Str::uuid(),
                'tenant_id' => $billing->tenant_id,
            ]));

            $this->updateBillingBalances($billing);

            return $payment;
        });
    }

    /**
     * Recalculate billing totals (subtotal, tax, total)
     */
    public function recalculateTotals(CaseBilling $billing): void
    {
        $subtotal = $billing->items()->sum('total');
        $taxAmount = 0;

        if ($billing->tax_rate) {
            $taxAmount = $subtotal * ($billing->tax_rate / 100);
        }

        $billing->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $subtotal + $taxAmount,
            'balance_due' => ($subtotal + $taxAmount) - $billing->paid_amount,
        ]);
    }

    /**
     * Update billing balances and status based on payments
     */
    public function updateBillingBalances(CaseBilling $billing): void
    {
        $paidAmount = $billing->payments()->sum('amount');
        $balanceDue = $billing->total_amount - $paidAmount;
        
        $status = CaseBillingStatus::Sent;
        if ($paidAmount >= $billing->total_amount) {
            $status = CaseBillingStatus::Paid;
            $billing->paid_at = now();
        } elseif ($paidAmount > 0) {
            $status = CaseBillingStatus::PartiallyPaid;
        } elseif ($billing->due_date && $billing->due_date->isPast()) {
            $status = CaseBillingStatus::Overdue;
        }

        $billing->update([
            'paid_amount' => $paidAmount,
            'balance_due' => max(0, $balanceDue),
            'status' => $status,
        ]);
    }

    /**
     * Sync expense recovery status
     */
    protected function syncExpenseRecovery(int $expenseId, float $recoveredAmount): void
    {
        $expense = CaseExpense::find($expenseId);
        if ($expense) {
            $expense->update([
                'recovery_status' => 'recovered', // Or calculate partial if needed
                // We could add a 'recovered_amount' field to CaseExpense if desired
            ]);
        }
    }

    /**
     * Update an existing case billing/invoice
     */
    public function updateInvoice(CaseBilling $billing, array $data, array $items): CaseBilling
    {
        return DB::transaction(function () use ($billing, $data, $items) {
            $billing->update($data);
            
            $billing->items()->delete();
            
            foreach ($items as $item) {
                $qty = (float)($item['quantity'] ?? 1);
                $price = (float)($item['unit_price'] ?? 0);
                $itemTotal = $qty * $price;
                
                $billing->items()->create([
                    'billing_id' => $billing->id,
                    'type' => $item['type'],
                    'description' => $item['description'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total' => $itemTotal,
                    'related_expense_id' => $item['related_expense_id'] ?? null,
                ]);
                
                if (!empty($item['related_expense_id'])) {
                    $this->syncExpenseRecovery($item['related_expense_id'], $itemTotal);
                }
            }

            $this->recalculateTotals($billing);

            \App\Jobs\Calendar\SyncCalendarEventJob::dispatchAfterResponse('billing', $billing->id);
            \App\Jobs\Documents\GenerateInvoicePdfJob::dispatchAfterResponse($billing);

            return $billing;
        });
    }

    /**
     * Update statuses for overdue invoices
     */
    public function processOverdueInvoices(): int
    {
        return CaseBilling::whereIn('status', [CaseBillingStatus::Sent, CaseBillingStatus::PartiallyPaid])
            ->where('due_date', '<', now())
            ->update(['status' => CaseBillingStatus::Overdue]);
    }
}
