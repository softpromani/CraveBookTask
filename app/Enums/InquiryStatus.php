<?php

namespace App\Enums;

enum InquiryStatus: string
{
    case Pending = 'pending';
    case Replied = 'replied';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Replied => 'Replied',
        };
    }
}
