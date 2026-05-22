<?php

namespace App\Services\Billing;

use App\Enums\BillingInvoiceStatus;
use App\Models\BillingInvoice;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionBillingService
{
    /**
     * Generate a billing invoice for a subscription cycle.
     */
    public function generateBillingInvoice(Subscription $subscription): BillingInvoice
    {
        return DB::transaction(function () use ($subscription) {
            $subscription->loadMissing('plan');

            $price = $subscription->plan->priceFor($subscription->billing_cycle->value);

            return BillingInvoice::create([
                'tenant_id'      => $subscription->tenant_id,
                'subscription_id' => $subscription->id,
                'invoice_number' => $this->generateInvoiceNumber($subscription->tenant_id),
                'amount'         => $price,
                'currency'       => config('billing.currency', 'MAD'),
                'status'         => BillingInvoiceStatus::Pending->value,
                'due_date'       => now()->addDays(config('billing.payment_due_days', 7)),
                'metadata'       => [
                    'plan_name'     => $subscription->plan->name,
                    'billing_cycle' => $subscription->billing_cycle->value,
                    'period_start'  => $subscription->starts_at?->toDateString(),
                    'period_end'    => $subscription->ends_at?->toDateString(),
                ],
            ]);
        });
    }

    /**
     * Mark a billing invoice as paid and record gateway data.
     */
    public function markPaid(BillingInvoice $invoice, array $paymentData = []): BillingInvoice
    {
        return DB::transaction(function () use ($invoice, $paymentData) {
            $invoice->update([
                'status'             => BillingInvoiceStatus::Paid->value,
                'paid_at'            => now(),
                'gateway'            => $paymentData['gateway'] ?? null,
                'gateway_invoice_id' => $paymentData['gateway_invoice_id'] ?? null,
            ]);

            return $invoice->fresh();
        });
    }

    /**
     * Mark a billing invoice as failed.
     */
    public function markFailed(BillingInvoice $invoice): BillingInvoice
    {
        $invoice->update([
            'status' => BillingInvoiceStatus::Failed->value,
        ]);

        return $invoice->fresh();
    }

    /**
     * Mark a billing invoice as refunded.
     */
    public function markRefunded(BillingInvoice $invoice): BillingInvoice
    {
        $invoice->update([
            'status' => BillingInvoiceStatus::Refunded->value,
        ]);

        return $invoice->fresh();
    }

    /**
     * Generate a unique, sequential invoice number.
     * Format: BILL-{YEAR}-{PADDED_ID}
     */
    public function generateInvoiceNumber(int $tenantId): string
    {
        $year  = now()->year;
        $count = BillingInvoice::where('tenant_id', $tenantId)
            ->whereYear('created_at', $year)
            ->count() + 1;

        return sprintf('BILL-%d-%04d-%04d', $year, $tenantId, $count);
    }
}
