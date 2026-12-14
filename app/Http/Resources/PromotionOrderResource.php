<?php

namespace App\Http\Resources;

use App\Models\PromotionOrder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PromotionOrder
 */
class PromotionOrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'promotion_date' => $this->promotion_date?->toDateString(),
            'amount' => (float) $this->amount,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'payment_provider' => $this->payment_provider,
            'payment_reference' => $this->payment_reference,
            'paid_at' => $this->paid_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'author' => $this->whenLoaded('author', fn () => [
                'id' => $this->author->id,
                'name' => $this->author->name,
                'email' => $this->author->email,
            ]),
            'book' => $this->whenLoaded('book', fn () => [
                'id' => $this->book->id,
                'title' => $this->book->title,
                'cover_url' => $this->book->cover_url,
                'price' => (float) $this->book->price,
            ]),
            'plan' => $this->whenLoaded('plan', fn () => [
                'id' => $this->plan->id,
                'name' => $this->plan->name,
                'price' => (float) $this->plan->price,
            ]),
        ];
    }
}
