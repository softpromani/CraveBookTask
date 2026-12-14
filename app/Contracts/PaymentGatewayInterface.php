<?php

namespace App\Contracts;

use App\DTOs\PaymentResult;
use App\Models\PromotionOrder;

interface PaymentGatewayInterface
{
    public function provider(): string;

    /**
     * @param  array<string, mixed>  $context
     */
    public function initiate(PromotionOrder $order, array $context = []): PaymentResult;

    /**
     * @param  array<string, mixed>  $context
     */
    public function verify(PromotionOrder $order, array $context = []): PaymentResult;
}
