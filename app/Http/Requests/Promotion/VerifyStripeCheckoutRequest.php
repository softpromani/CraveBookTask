<?php

namespace App\Http\Requests\Promotion;

use Illuminate\Foundation\Http\FormRequest;

class VerifyStripeCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAuthor() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', 'exists:promotion_orders,id'],
            'session_id' => ['required', 'string', 'max:255'],
        ];
    }
}
