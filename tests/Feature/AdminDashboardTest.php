<?php

use App\Enums\InquiryStatus;
use App\Mail\ContactInquiryReplyMail;
use App\Models\Book;
use App\Models\ContactInquiry;
use App\Models\NewsletterSubscriber;
use App\Models\PromotionOrder;
use App\Models\User;
use Database\Seeders\PromotionPlanSeeder;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;

it('allows admin to view authors, orders, and newsletter subscribers', function () {
    $this->seed(PromotionPlanSeeder::class);

    $admin = User::factory()->admin()->create();
    $author = User::factory()->author()->create(['name' => 'Elena Vance']);
    $book = Book::factory()->for($author, 'author')->create();
    PromotionOrder::factory()->for($author, 'author')->for($book, 'book')->create();
    NewsletterSubscriber::factory()->create(['email' => 'reader@example.com']);

    Sanctum::actingAs($admin);

    $this->getJson('/api/admin/authors')
        ->assertOk()
        ->assertJsonPath('data.0.name', 'Elena Vance')
        ->assertJsonPath('data.0.books_count', 1);

    $this->getJson('/api/admin/orders')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $this->getJson('/api/admin/subscribers')
        ->assertOk()
        ->assertJsonFragment(['email' => 'reader@example.com']);
});

it('emails the user and marks contact inquiry as replied when admin replies', function () {
    Mail::fake();

    $admin = User::factory()->admin()->create();
    $inquiry = ContactInquiry::factory()->create([
        'name' => 'John Reader',
        'email' => 'john@example.com',
        'status' => InquiryStatus::Pending,
    ]);

    Sanctum::actingAs($admin);

    $response = $this->postJson("/api/admin/inquiries/{$inquiry->id}/reply", [
        'reply' => 'Hi John, thank you for reaching out! We have updated your account.',
    ]);

    $response->assertOk()
        ->assertJsonPath('inquiry.status', InquiryStatus::Replied->value)
        ->assertJsonPath('inquiry.status_label', 'Replied');

    Mail::assertSent(ContactInquiryReplyMail::class, function (ContactInquiryReplyMail $mail) {
        return $mail->hasTo('john@example.com');
    });

    $this->assertDatabaseHas('contact_inquiries', [
        'id' => $inquiry->id,
        'status' => InquiryStatus::Replied->value,
        'replied_by' => $admin->id,
    ]);
});
