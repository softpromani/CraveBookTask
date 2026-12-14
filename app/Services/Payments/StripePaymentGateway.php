<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;
use App\DTOs\PaymentResult;
use App\Enums\PromotionOrderStatus;
use App\Models\PromotionOrder;
use Illuminate\Validation\ValidationException;
use Stripe\StripeClient;

class StripePaymentGateway implements PaymentGatewayInterface
{
    public function __construct(
        private readonly ?StripeClient $client = null,
    ) {}

    public function provider(): string
    {
        return 'stripe';
    }

    public function isConfigured(): bool
    {
        return filled(config('services.stripe.secret'));
    }

    public function initiate(PromotionOrder $order, array $context = []): PaymentResult
    {
        $client = $this->resolveClient();

        $appUrl = rtrim((string) config('app.url'), '/');
        $rawSuccessUrl = $context['success_url'] ?? "{$appUrl}/author/checkout?stripe_status=success&order_id={$order->id}&session_id={CHECKOUT_SESSION_ID}";
        $successUrl = str_replace('{ORDER_ID}', (string) $order->id, $rawSuccessUrl);
        $cancelUrl = $context['cancel_url'] ?? "{$appUrl}/author/checkout?stripe_status=cancelled&order_id={$order->id}";

        $order->loadMissing(['book', 'plan', 'author']);

        $session = $client->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $order->author?->email,
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => 'usd',
                    'unit_amount' => (int) round(((float) $order->amount) * 100),
                    'product_data' => [
                        'name' => "{$order->plan->name} — {$order->book->title}",
                        'description' => "Scheduled promotion date: {$order->promotion_date->format('Y-m-d')}",
                    ],
                ],
            ]],
            'metadata' => [
                'promotion_order_id' => (string) $order->id,
                'author_id' => (string) $order->author_id,
            ],
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
        ]);

        return new PaymentResult(
            requiresRedirect: true,
            status: PromotionOrderStatus::Pending,
            provider: $this->provider(),
            reference: $session->id,
            checkoutUrl: $session->url,
            message: 'Redirecting to Stripe Checkout.',
        );
    }

    public function verify(PromotionOrder $order, array $context = []): PaymentResult
    {
        $client = $this->resolveClient();
        $sessionId = (string) ($context['session_id'] ?? $order->payment_reference);

        if ($sessionId === '') {
            throw ValidationException::withMessages([
                'session_id' => ['Missing Stripe Checkout session identifier.'],
            ]);
        }

        $session = $client->checkout->sessions->retrieve($sessionId);

        if (($session->payment_status ?? null) !== 'paid') {
            throw ValidationException::withMessages([
                'payment' => ['Stripe payment has not been completed yet.'],
            ]);
        }

        return new PaymentResult(
            requiresRedirect: false,
            status: PromotionOrderStatus::Confirmed,
            provider: $this->provider(),
            reference: (string) ($session->payment_intent ?: $session->id),
            paidAt: now(),
            message: 'Stripe test-mode payment verified.',
        );
    }

    private function resolveClient(): StripeClient
    {
        if ($this->client) {
            return $this->client;
        }

        $secret = (string) config('services.stripe.secret');

        if ($secret === '') {
            throw ValidationException::withMessages([
                'payment_method' => ['Stripe test mode is not configured. Please set STRIPE_KEY and STRIPE_SECRET in .env or use Demo Card Checkout.'],
            ]);
        }

        return new StripeClient($secret);
    }
}
