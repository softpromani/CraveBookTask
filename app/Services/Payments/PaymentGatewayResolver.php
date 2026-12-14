<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;
use Illuminate\Validation\ValidationException;

class PaymentGatewayResolver
{
    public function __construct(
        private readonly DemoPaymentGateway $demoGateway,
        private readonly StripePaymentGateway $stripeGateway,
    ) {}

    public function resolve(string $provider): PaymentGatewayInterface
    {
        return match ($provider) {
            'demo' => $this->demoGateway,
            'stripe' => $this->stripeGateway,
            default => throw ValidationException::withMessages([
                'payment_method' => ["Unsupported payment method [{$provider}]."],
            ]),
        };
    }

    public function isStripeConfigured(): bool
    {
        return $this->stripeGateway->isConfigured();
    }
}
