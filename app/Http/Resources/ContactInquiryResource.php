<?php

namespace App\Http\Resources;

use App\Models\ContactInquiry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ContactInquiry
 */
class ContactInquiryResource extends JsonResource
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
            'message' => $this->message,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'admin_reply' => $this->admin_reply,
            'replied_at' => $this->replied_at?->toISOString(),
            'replier' => $this->whenLoaded('replier', fn () => $this->replier ? [
                'id' => $this->replier->id,
                'name' => $this->replier->name,
            ] : null),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
