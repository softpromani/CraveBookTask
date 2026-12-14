<?php

use App\Enums\InquiryStatus;
use App\Models\Book;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Database\Seeders\PromotionPlanSeeder;

it('returns featured books and promotion plans on home endpoint', function () {
    $this->seed(PromotionPlanSeeder::class);

    $author = User::factory()->author()->create();
    Book::factory()->featured()->for($author, 'author')->count(2)->create();

    $response = $this->getJson('/api/home');

    $response->assertOk()
        ->assertJsonCount(2, 'featured_books')
        ->assertJsonCount(4, 'promotion_plans');
});

it('lists all books and shows single book details', function () {
    $author = User::factory()->author()->create(['name' => 'Elena Vance']);
    $book = Book::factory()->for($author, 'author')->create([
        'title' => 'The Glass Cartographer',
        'price' => 14.99,
    ]);

    $this->getJson('/api/books')
        ->assertOk()
        ->assertJsonFragment(['title' => 'The Glass Cartographer']);

    $this->getJson("/api/books/{$book->id}")
        ->assertOk()
        ->assertJsonPath('data.title', 'The Glass Cartographer')
        ->assertJsonPath('data.author.name', 'Elena Vance');
});

it('subscribes a visitor to the newsletter and validates email', function () {
    $this->postJson('/api/newsletter/subscribe', ['email' => 'not-an-email'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    $this->postJson('/api/newsletter/subscribe', ['email' => 'Reader@Example.com'])
        ->assertCreated();

    expect(NewsletterSubscriber::query()->where('email', 'reader@example.com')->exists())->toBeTrue();
});

it('stores a contact inquiry and validates fields', function () {
    $this->postJson('/api/contact', ['name' => 'A', 'email' => 'bad', 'message' => 'short'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'message']);

    $this->postJson('/api/contact', [
        'name' => 'Claire Bennett',
        'email' => 'claire@example.com',
        'message' => 'I would like more information about launch promotions.',
    ])->assertCreated();

    $this->assertDatabaseHas('contact_inquiries', [
        'email' => 'claire@example.com',
        'status' => InquiryStatus::Pending->value,
    ]);
});
