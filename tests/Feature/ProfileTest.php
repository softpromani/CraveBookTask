<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

it('allows an authenticated user to update profile details and avatar', function () {
    Storage::fake('public');

    $author = User::factory()->author()->create([
        'name' => 'Old Name',
        'email' => 'old@example.com',
    ]);
    $otherUser = User::factory()->author()->create(['email' => 'taken@example.com']);

    Sanctum::actingAs($author);

    $this->putJson('/api/profile', [
        'name' => 'Updated Name',
        'email' => $otherUser->email,
    ])->assertUnprocessable()->assertJsonValidationErrors(['email']);

    $response = $this->post('/api/profile', [
        '_method' => 'PUT',
        'name' => 'Elena Vance',
        'email' => 'elena.updated@example.com',
        'bio' => 'Bestselling historical fiction author.',
        'website' => 'https://elenavance.example.com',
        'avatar' => UploadedFile::fake()->image('avatar.png', 200, 200),
    ], ['Accept' => 'application/json']);

    $response->assertOk()
        ->assertJsonPath('user.name', 'Elena Vance')
        ->assertJsonPath('user.email', 'elena.updated@example.com')
        ->assertJsonPath('user.bio', 'Bestselling historical fiction author.')
        ->assertJsonPath('user.website', 'https://elenavance.example.com');

    expect($author->fresh()->avatar)->not->toBeNull();
    Storage::disk('public')->assertExists($author->fresh()->avatar);
});

it('validates current password and allows changing password', function () {
    $user = User::factory()->author()->create([
        'password' => Hash::make('OldPassword123!'),
    ]);

    Sanctum::actingAs($user);

    $this->putJson('/api/profile/password', [
        'current_password' => 'WrongPassword!',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])->assertUnprocessable()->assertJsonValidationErrors(['current_password']);

    $this->putJson('/api/profile/password', [
        'current_password' => 'OldPassword123!',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])->assertOk();

    expect(Hash::check('NewPassword123!', $user->fresh()->password))->toBeTrue();
});
