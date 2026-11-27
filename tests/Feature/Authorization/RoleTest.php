<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

test('an admin role is recognized by the user model', function () {
    Role::create(['name' => 'admin']);

    $user = User::factory()->create();
    $user->assignRole('admin');

    expect($user->fresh()->isAdmin())->toBeTrue();
});

test('a regular user is not considered an admin', function () {
    $user = User::factory()->create();

    expect($user->isAdmin())->toBeFalse();
});

test('the database seeder creates an admin user with the admin role', function () {
    $this->seed();

    $admin = User::where('email', 'admin@example.com')->firstOrFail();

    expect($admin->isAdmin())->toBeTrue();
    expect($admin->hasRole('admin'))->toBeTrue();
});
