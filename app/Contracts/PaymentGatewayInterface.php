<?php

namespace App\Contracts;

use App\Models\BillingInvoice;
use App\Models\PaymentTransaction;
use App\Models\Subscription;

interface PaymentGatewayInterface
{
    /**
     * Create a payment checkout session for a billing invoice.
     * Returns gateway-specific checkout data (URL, token, etc.)
     */
    public function createCheckout(BillingInvoice $invoice, array $options = []): array;

    /**
     * Verify a payment by its gateway reference.
     */
    public function verifyPayment(string $reference): bool;

    /**
     * Issue a refund for a payment transaction.
     */
    public function refund(PaymentTransaction $transaction, float $amount): bool;

    /**
     * Cancel a subscription at the gateway level.
     */
    public function cancelSubscription(Subscription $subscription): bool;

    /**
     * Return the gateway identifier string (e.g., 'stripe', 'cmi', 'mock').
     */
    public function getGatewayName(): string;
}
