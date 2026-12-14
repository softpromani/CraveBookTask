<?php

namespace App\DTOs;

use App\Enums\PromotionOrderStatus;
use Carbon\CarbonInterface;

final readonly class PaymentResult
{
    public function __construct(
        public bool $requiresRedirect,
        public PromotionOrderStatus $status,
        public string $provider,
        public string $reference,
        public ?string $checkoutUrl = null,
        public ?CarbonInterface $paidAt = null,
        public ?string $message = null,
    ) {}
}
