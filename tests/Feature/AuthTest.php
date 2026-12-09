<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->withoutVite();
});

it('registers an author with a hashed password', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'New Author',
        'email' => 'author@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('posts.index'));
    $this->assertAuthenticated();

    $user = User::where('email', 'author@example.com')->first();

    expect($user->role)->toBe('author')
        ->and(Hash::check('password123', $user->password))->toBeTrue();
});

it('rejects a wrong password confirmation', function () {
    $this->post(route('register.store'), [
        'name' => 'New Author',
        'email' => 'author@example.com',
        'password' => 'password123',
        'password_confirmation' => 'wrongpassword',
    ])->assertSessionHasErrors('password');
});

it('logs in with the correct credentials', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password123'),
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password123',
    ])->assertRedirect(route('posts.index'));

    $this->assertAuthenticatedAs($user);
});

it('rejects incorrect login credentials with a neutral message', function () {
    $user = User::factory()->create();

    $this->from(route('login'))
        ->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');
});

it('logs out the authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});