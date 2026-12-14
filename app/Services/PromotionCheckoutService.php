<?php

namespace App\Services;

use App\DTOs\PaymentResult;
use App\Enums\PromotionOrderStatus;
use App\Models\Book;
use App\Models\PromotionOrder;
use App\Models\PromotionPlan;
use App\Models\User;
use App\Services\Payments\PaymentGatewayResolver;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PromotionCheckoutService
{
    public function __construct(
        private readonly PaymentGatewayResolver $gatewayResolver,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @return array{order: PromotionOrder, payment: PaymentResult}
     */
    public function checkout(User $author, array $data): array
    {
        $book = Book::query()->findOrFail($data['book_id']);

        if ($book->author_id !== $author->id) {
            throw ValidationException::withMessages([
                'book_id' => ['You can only book promotions for your own books.'],
            ]);
        }

        $plan = PromotionPlan::query()->findOrFail($data['promotion_plan_id']);
        $paymentMethod = (string) ($data['payment_method'] ?? 'demo');
        $gateway = $this->gatewayResolver->resolve($paymentMethod);

        return DB::transaction(function () use ($author, $book, $plan, $data, $gateway, $paymentMethod): array {
            $order = PromotionOrder::query()->create([
                'author_id' => $author->id,
                'book_id' => $book->id,
                'promotion_plan_id' => $plan->id,
                'promotion_date' => $data['promotion_date'],
                'amount' => $plan->price,
                'status' => PromotionOrderStatus::Pending,
                'payment_provider' => $paymentMethod,
            ]);

            $result = $gateway->initiate($order, [
                'success_url' => $data['success_url'] ?? null,
                'cancel_url' => $data['cancel_url'] ?? null,
            ]);

            $order->update([
                'status' => $result->status,
                'payment_provider' => $result->provider,
                'payment_reference' => $result->reference,
                'paid_at' => $result->paidAt,
            ]);

            return [
                'order' => $order->fresh(['book.author', 'plan', 'author']),
                'payment' => $result,
            ];
        });
    }

    public function verifyStripeCheckout(User $author, PromotionOrder $order, string $sessionId): PromotionOrder
    {
        if ($order->author_id !== $author->id) {
            throw ValidationException::withMessages([
                'order_id' => ['You do not have permission to verify this order.'],
            ]);
        }

        if ($order->status === PromotionOrderStatus::Confirmed && $order->paid_at !== null) {
            return $order->load(['book.author', 'plan', 'author']);
        }

        $gateway = $this->gatewayResolver->resolve('stripe');
        $result = $gateway->verify($order, ['session_id' => $sessionId]);

        $order->update([
            'status' => $result->status,
            'payment_reference' => $result->reference,
            'paid_at' => $result->paidAt,
        ]);

        return $order->fresh(['book.author', 'plan', 'author']);
    }
}
