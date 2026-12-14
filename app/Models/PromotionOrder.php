<?php

namespace App\Models;

use App\Enums\PromotionOrderStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'author_id',
    'book_id',
    'promotion_plan_id',
    'promotion_date',
    'amount',
    'status',
    'payment_provider',
    'payment_reference',
    'paid_at',
])]
class PromotionOrder extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'promotion_date' => 'date',
            'amount' => 'decimal:2',
            'status' => PromotionOrderStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PromotionPlan::class, 'promotion_plan_id');
    }
}
