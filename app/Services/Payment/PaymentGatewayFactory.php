<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;

class PaymentGatewayFactory
{
    /**
     * Resolve and return the configured payment gateway.
     *
     * Configure via .env: PAYMENT_GATEWAY=mock|stripe|cmi
     * Default: mock (safe for development)
     */
    public static function make(?string $gateway = null): PaymentGatewayInterface
    {
        $driver = $gateway ?? config('billing.payment_gateway', 'mock');

        return match($driver) {
            'stripe' => app(StripeGateway::class),
            'cmi'    => app(CmiGateway::class),
            'mock'   => app(MockGateway::class),
            default  => throw new \InvalidArgumentException(
                "Unknown payment gateway driver: [{$driver}]. Supported: mock, stripe, cmi"
            ),
        };
    }
}
