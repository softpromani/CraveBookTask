<?php

namespace App\Http\Controllers\Api\Author;

use App\Http\Controllers\Controller;
use App\Http\Requests\Promotion\StorePromotionOrderRequest;
use App\Http\Requests\Promotion\VerifyStripeCheckoutRequest;
use App\Http\Resources\PromotionOrderResource;
use App\Models\PromotionOrder;
use App\Services\Payments\PaymentGatewayResolver;
use App\Services\PromotionCheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PromotionOrderController extends Controller
{
    public function __construct(
        private readonly PromotionCheckoutService $checkoutService,
        private readonly PaymentGatewayResolver $gatewayResolver,
    ) {}

    public function paymentConfig(): JsonResponse
    {
        return response()->json([
            'stripe_enabled' => $this->gatewayResolver->isStripeConfigured(),
            'stripe_publishable_key' => config('services.stripe.key'),
        ]);
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $orders = $request->user()
            ->promotionOrders()
            ->with(['book', 'plan', 'author'])
            ->latest()
            ->get();

        return PromotionOrderResource::collection($orders);
    }

    public function store(StorePromotionOrderRequest $request): JsonResponse
    {
        $result = $this->checkoutService->checkout($request->user(), $request->validated());

        return response()->json([
            'message' => $result['payment']->message ?? 'Promotion order processed.',
            'requires_redirect' => $result['payment']->requiresRedirect,
            'checkout_url' => $result['payment']->checkoutUrl,
            'order' => new PromotionOrderResource($result['order']),
        ], 201);
    }

    public function verifyStripe(VerifyStripeCheckoutRequest $request): JsonResponse
    {
        $order = PromotionOrder::query()->findOrFail($request->integer('order_id'));

        $verifiedOrder = $this->checkoutService->verifyStripeCheckout(
            $request->user(),
            $order,
            $request->string('session_id')->toString()
        );

        return response()->json([
            'message' => 'Stripe test-mode payment confirmed!',
            'order' => new PromotionOrderResource($verifiedOrder),
        ]);
    }
}
