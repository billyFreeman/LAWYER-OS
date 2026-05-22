<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Models\BillingInvoice;
use App\Models\PaymentTransaction;
use App\Models\Subscription;

/**
 * StripeGateway — interface-compliant stub.
 * Wire up with the official Stripe PHP SDK when ready.
 * DO NOT add stripe/stripe-php dependency until explicitly requested.
 */
class StripeGateway implements PaymentGatewayInterface
{
    public function createCheckout(BillingInvoice $invoice, array $options = []): array
    {
        // TODO: Implement Stripe Checkout Session creation
        // $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
        // $session = $stripe->checkout->sessions->create([...]);
        throw new \RuntimeException('Stripe gateway not yet configured. Set PAYMENT_GATEWAY=mock for development.');
    }

    public function verifyPayment(string $reference): bool
    {
        // TODO: Retrieve and verify Stripe Payment Intent
        throw new \RuntimeException('Stripe gateway not yet configured.');
    }

    public function refund(PaymentTransaction $transaction, float $amount): bool
    {
        // TODO: Create Stripe Refund
        throw new \RuntimeException('Stripe gateway not yet configured.');
    }

    public function cancelSubscription(Subscription $subscription): bool
    {
        // TODO: Cancel Stripe Subscription
        throw new \RuntimeException('Stripe gateway not yet configured.');
    }

    public function getGatewayName(): string
    {
        return 'stripe';
    }
}
