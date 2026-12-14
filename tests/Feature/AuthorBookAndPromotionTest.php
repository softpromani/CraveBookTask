<?php

use App\DTOs\PaymentResult;
use App\Enums\PromotionOrderStatus;
use App\Models\Book;
use App\Models\PromotionOrder;
use App\Models\PromotionPlan;
use App\Models\User;
use App\Services\Payments\StripePaymentGateway;
use Database\Seeders\PromotionPlanSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

it('allows an author to create, update, and delete their own book with cover upload', function () {
    Storage::fake('public');

    $author = User::factory()->author()->create();
    Sanctum::actingAs($author);

    $createResponse = $this->post('/api/author/books', [
        'title' => 'Tides of Meridian',
        'description' => 'An atmospheric fantasy novel set along the northern cliffs.',
        'price' => 15.99,
        'cover_image' => UploadedFile::fake()->image('cover.png', 400, 560),
    ], ['Accept' => 'application/json']);

    $createResponse->assertCreated()
        ->assertJsonPath('book.title', 'Tides of Meridian');

    $bookId = $createResponse->json('book.id');
    $storedCover = $createResponse->json('book.cover_image');
    Storage::disk('public')->assertExists($storedCover);

    $this->putJson("/api/author/books/{$bookId}", [
        'title' => 'Tides of Meridian (Revised)',
        'description' => 'Updated synopsis for the second edition release.',
        'price' => 17.50,
    ])->assertOk()->assertJsonPath('book.title', 'Tides of Meridian (Revised)');

    $this->deleteJson("/api/author/books/{$bookId}")->assertOk();
    $this->assertDatabaseMissing('books', ['id' => $bookId]);
});

it('prevents an author from modifying another authors book', function () {
    $owner = User::factory()->author()->create();
    $otherAuthor = User::factory()->author()->create();
    $book = Book::factory()->for($owner, 'author')->create();

    Sanctum::actingAs($otherAuthor);

    $this->putJson("/api/author/books/{$book->id}", [
        'title' => 'Hacked Title',
        'description' => 'Should be forbidden by BookPolicy.',
        'price' => 9.99,
    ])->assertForbidden();

    $this->deleteJson("/api/author/books/{$book->id}")->assertForbidden();
});

it('allows an author to book a promotion using demo checkout and view my promotions', function () {
    $this->seed(PromotionPlanSeeder::class);

    $author = User::factory()->author()->create();
    $book = Book::factory()->for($author, 'author')->create();
    $plan = PromotionPlan::query()->firstOrFail();

    Sanctum::actingAs($author);

    $this->getJson('/api/author/promotion-plans')
        ->assertOk()
        ->assertJsonCount(4, 'data');

    $checkout = $this->postJson('/api/author/checkout', [
        'promotion_plan_id' => $plan->id,
        'book_id' => $book->id,
        'promotion_date' => now()->addDays(7)->toDateString(),
        'payment_method' => 'demo',
    ]);

    $checkout->assertCreated()
        ->assertJsonPath('requires_redirect', false)
        ->assertJsonPath('order.status', PromotionOrderStatus::Confirmed->value);

    $this->getJson('/api/author/promotions')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.book.id', $book->id);
});

it('rejects past promotion dates and books owned by another author', function () {
    $this->seed(PromotionPlanSeeder::class);

    $author = User::factory()->author()->create();
    $otherBook = Book::factory()->create();
    $plan = PromotionPlan::query()->firstOrFail();

    Sanctum::actingAs($author);

    $this->postJson('/api/author/checkout', [
        'promotion_plan_id' => $plan->id,
        'book_id' => $otherBook->id,
        'promotion_date' => now()->subDay()->toDateString(),
        'payment_method' => 'demo',
    ])->assertUnprocessable();
});

it('supports stripe test-mode checkout initiation and session verification', function () {
    $this->seed(PromotionPlanSeeder::class);

    $author = User::factory()->author()->create();
    $book = Book::factory()->for($author, 'author')->create();
    $plan = PromotionPlan::query()->firstOrFail();

    $mockStripe = Mockery::mock(StripePaymentGateway::class);
    $mockStripe->shouldReceive('isConfigured')->andReturn(true);
    $mockStripe->shouldReceive('initiate')->once()->andReturn(new PaymentResult(
        requiresRedirect: true,
        status: PromotionOrderStatus::Pending,
        provider: 'stripe',
        reference: 'cs_test_123456',
        checkoutUrl: 'https://checkout.stripe.com/c/pay/cs_test_123456',
        message: 'Redirecting to Stripe Checkout.'
    ));
    $mockStripe->shouldReceive('verify')->once()->andReturn(new PaymentResult(
        requiresRedirect: false,
        status: PromotionOrderStatus::Confirmed,
        provider: 'stripe',
        reference: 'pi_test_999',
        paidAt: now(),
        message: 'Stripe test-mode payment verified.'
    ));

    $this->app->instance(StripePaymentGateway::class, $mockStripe);

    Sanctum::actingAs($author);

    $initResponse = $this->postJson('/api/author/checkout', [
        'promotion_plan_id' => $plan->id,
        'book_id' => $book->id,
        'promotion_date' => now()->addDays(4)->toDateString(),
        'payment_method' => 'stripe',
        'return_origin' => 'http://127.0.0.1:8000',
    ]);

    $initResponse->assertCreated()
        ->assertJsonPath('requires_redirect', true)
        ->assertJsonPath('checkout_url', 'https://checkout.stripe.com/c/pay/cs_test_123456')
        ->assertJsonPath('order.status', PromotionOrderStatus::Pending->value);

    $orderId = $initResponse->json('order.id');

    $verifyResponse = $this->postJson('/api/author/checkout/stripe/verify', [
        'order_id' => $orderId,
        'session_id' => 'cs_test_123456',
    ]);

    $verifyResponse->assertOk()
        ->assertJsonPath('order.status', PromotionOrderStatus::Confirmed->value)
        ->assertJsonPath('order.payment_reference', 'pi_test_999');

    expect(PromotionOrder::query()->find($orderId)?->status)->toBe(PromotionOrderStatus::Confirmed);
});
