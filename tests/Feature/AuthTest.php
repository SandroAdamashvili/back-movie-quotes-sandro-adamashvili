<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a user is registered', function () {
    $this->withHeader('Origin', 'http://localhost:3000')->get(route('sanctum.csrf-cookie'));

    $token = csrf_token();

    $userData = [
        'name'                  => 'sandro',
        'email'                 => 'sandro.adamashvili1@gmail.com',
        'password'              => 'password123',
        'password_confirmation' => 'password123',
    ];

    $response = $this->withHeader('Origin', 'http://localhost:3000')
        ->withHeader('X-CSRF-TOKEN', $token)
        ->postJson(route('auth.signup'), $userData);

    $response->assertOk();

    $this->assertDatabaseHas('users', [
        'email' => 'sandro.adamashvili1@gmail.com',
    ]);
});

test('a user is logged in with email', function () {
    $user = User::factory()->create();

    $userData = [
        'email'    => $user->email,
        'password' => 'password',
    ];

    $this->withHeader('Origin', 'http://localhost:3000')->get(route('sanctum.csrf-cookie'));
    $token = csrf_token();

    $response = $this->withHeader('Origin', 'http://localhost:3000')
        ->withHeader('X-CSRF-TOKEN', $token)
        ->postJson(route('auth.login'), $userData);

    $response->assertOk();
    $this->assertAuthenticatedAs($user);
});

test('a user is logged in with username', function () {
    $user = User::factory()->create();

    $userData = [
        'email'    => $user->name,
        'password' => 'password',
    ];

    $this->withHeader('Origin', 'http://localhost:3000')->get(route('sanctum.csrf-cookie'));
    $token = csrf_token();

    $response = $this->withHeader('Origin', 'http://localhost:3000')
        ->withHeader('X-CSRF-TOKEN', $token)
        ->postJson(route('auth.login'), $userData);

    $response->assertOk();
    $this->assertAuthenticatedAs($user);
});
