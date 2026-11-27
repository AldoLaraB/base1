<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

test('a user can log in through the api and receive a token', function () {
    $user = User::factory()->create([
        'password' => 'password',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response
        ->assertOk()
        ->assertJsonStructure([
            'user' => ['id', 'name', 'email'],
            'token',
            'token_type',
        ]);

    expect($response->json('token'))->toBeString()->not->toBeEmpty();
});

test('an authenticated user can retrieve their api profile', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $this->getJson('/api/me')
        ->assertOk()
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonPath('user.email', $user->email);
});

test('a user can register through the api and receives the default role', function () {
    Role::create(['name' => 'user']);

    $response = $this->postJson('/api/register', [
        'name' => 'API User',
        'email' => 'api@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertCreated();

    $user = User::where('email', 'api@example.com')->firstOrFail();

    expect($user->hasRole('user'))->toBeTrue();
    expect($user->is_active)->toBeTrue();
});
