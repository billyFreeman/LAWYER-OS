<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Models\BillingInvoice;
use App\Models\PaymentTransaction;
use App\Models\Subscription;
use Illuminate\Support\Facades\Log;

/**
 * MockGateway — used in development/testing.
 * Simulates all gateway behaviors without real API calls.
 */
class MockGateway implements PaymentGatewayInterface
{
    public function createCheckout(BillingInvoice $invoice, array $options = []): array
    {
        Log::info("[MockGateway] Creating checkout for invoice #{$invoice->id} amount: {$invoice->amount} {$invoice->currency}");

        return [
            'gateway'     => $this->getGatewayName(),
            'checkout_url' => url("/billing/mock-checkout/{$invoice->id}"),
            'reference'   => 'MOCK-' . strtoupper(uniqid()),
            'amount'      => $invoice->amount,
            'currency'    => $invoice->currency,
            'expires_at'  => now()->addHour()->toIso8601String(),
        ];
    }

    public function verifyPayment(string $reference): bool
    {
        Log::info("[MockGateway] Verifying payment reference: {$reference}");
        // In mock mode, all payments starting with MOCK- are considered successful
        return str_starts_with($reference, 'MOCK-');
    }

    public function refund(PaymentTransaction $transaction, float $amount): bool
    {
        Log::info("[MockGateway] Refunding transaction #{$transaction->id} amount: {$amount}");
        return true;
    }

    public function cancelSubscription(Subscription $subscription): bool
    {
        Log::info("[MockGateway] Canceling subscription #{$subscription->id}");
        return true;
    }

    public function getGatewayName(): string
    {
        return 'mock';
    }
}
