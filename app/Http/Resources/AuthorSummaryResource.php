<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class AuthorSummaryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'books_count' => (int) ($this->books_count ?? 0),
            'promotion_orders_count' => (int) ($this->promotion_orders_count ?? 0),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
