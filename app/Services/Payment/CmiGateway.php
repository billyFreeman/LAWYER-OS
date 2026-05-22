<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Models\BillingInvoice;
use App\Models\PaymentTransaction;
use App\Models\Subscription;

/**
 * CmiGateway — stub for CMI Morocco payment gateway.
 * CMI (Centre Monétique Interbancaire) is Morocco's primary payment processor.
 * Interface-compliant — wire with CMI API when credentials are available.
 */
class CmiGateway implements PaymentGatewayInterface
{
    public function createCheckout(BillingInvoice $invoice, array $options = []): array
    {
        // TODO: Implement CMI payment form generation
        // CMI uses a server-to-server POST with HASH verification
        throw new \RuntimeException('CMI Morocco gateway not yet configured. Set PAYMENT_GATEWAY=mock for development.');
    }

    public function verifyPayment(string $reference): bool
    {
        // TODO: Verify CMI callback hash signature
        throw new \RuntimeException('CMI Morocco gateway not yet configured.');
    }

    public function refund(PaymentTransaction $transaction, float $amount): bool
    {
        // TODO: CMI refund API call
        throw new \RuntimeException('CMI Morocco gateway not yet configured.');
    }

    public function cancelSubscription(Subscription $subscription): bool
    {
        // CMI does not natively support subscription management
        // Cancellation is handled at application level only
        return true;
    }

    public function getGatewayName(): string
    {
        return 'cmi';
    }
}
