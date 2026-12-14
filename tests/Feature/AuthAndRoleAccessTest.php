<?php

use App\Enums\UserRole;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('allows authors to register and log in', function () {
    $register = $this->postJson('/api/auth/register', [
        'name' => 'New Author',
        'email' => 'newauthor@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $register->assertCreated()
        ->assertJsonPath('user.role', UserRole::Author->value)
        ->assertJsonStructure(['token', 'user']);

    $this->postJson('/api/auth/login', [
        'email' => 'newauthor@example.com',
        'password' => 'Password123!',
    ])->assertOk()->assertJsonStructure(['token', 'user']);
});

it('enforces strict role-based access control between admin and author', function () {
    $this->getJson('/api/author/books')->assertUnauthorized();
    $this->getJson('/api/admin/authors')->assertUnauthorized();

    $author = User::factory()->author()->create();
    Sanctum::actingAs($author);

    $this->getJson('/api/author/books')->assertOk();
    $this->getJson('/api/admin/authors')->assertForbidden();
    $this->getJson('/api/admin/orders')->assertForbidden();
    $this->getJson('/api/admin/inquiries')->assertForbidden();
    $this->getJson('/api/admin/subscribers')->assertForbidden();

    $admin = User::factory()->admin()->create();
    Sanctum::actingAs($admin);

    $this->getJson('/api/admin/authors')->assertOk();
    $this->getJson('/api/author/books')->assertForbidden();
    $this->getJson('/api/author/promotions')->assertForbidden();
});
