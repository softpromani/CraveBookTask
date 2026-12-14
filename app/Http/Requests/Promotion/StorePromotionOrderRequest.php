<?php

namespace App\Http\Requests\Promotion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePromotionOrderRequest extends FormRequest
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
            'promotion_plan_id' => ['required', 'integer', 'exists:promotion_plans,id'],
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'promotion_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['sometimes', 'string', Rule::in(['demo', 'stripe'])],
            'success_url' => ['nullable', 'url'],
            'cancel_url' => ['nullable', 'url'],
        ];
    }
}
