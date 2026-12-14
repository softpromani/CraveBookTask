<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;
use App\DTOs\PaymentResult;
use App\Enums\PromotionOrderStatus;
use App\Models\PromotionOrder;
use Illuminate\Support\Str;

class DemoPaymentGateway implements PaymentGatewayInterface
{
    public function provider(): string
    {
        return 'demo';
    }

    public function initiate(PromotionOrder $order, array $context = []): PaymentResult
    {
        $reference = 'DEMO-'.strtoupper(Str::random(10));

        return new PaymentResult(
            requiresRedirect: false,
            status: PromotionOrderStatus::Confirmed,
            provider: $this->provider(),
            reference: $reference,
            paidAt: now(),
            message: 'Demo payment confirmed.',
        );
    }

    public function verify(PromotionOrder $order, array $context = []): PaymentResult
    {
        return new PaymentResult(
            requiresRedirect: false,
            status: PromotionOrderStatus::Confirmed,
            provider: $this->provider(),
            reference: $order->payment_reference ?: 'DEMO-VERIFIED',
            paidAt: $order->paid_at ?? now(),
            message: 'Demo payment verified.',
        );
    }
}
