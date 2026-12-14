<?php

namespace App\Enums;

enum PromotionOrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Scheduled = 'scheduled';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending Payment',
            self::Confirmed => 'Confirmed',
            self::Scheduled => 'Scheduled',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }
}
