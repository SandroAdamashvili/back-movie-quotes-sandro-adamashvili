<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

uses(RefreshDatabase::class);

test('google redirect returns oauth url', function () {
    Socialite::shouldReceive('driver->stateless->redirect->getTargetUrl')
        ->once()
        ->andReturn('https://accounts.google.com/o/oauth2/auth?fake=1');

    $response = $this->get(route('auth.google.redirect'));

    $response->assertOk()
        ->assertJson([
            'url' => 'https://accounts.google.com/o/oauth2/auth?fake=1',
        ]);
});

test('google callback creates and logs in user', function () {
    $googleUser = new SocialiteUser;
    $googleUser->id = 'google-123';
    $googleUser->email = 'google@example.com';
    $googleUser->name = 'Google Tester';
    $googleUser->avatar = 'https://via.placeholder.com/150';

    Socialite::shouldReceive('driver->stateless->user')
        ->once()
        ->andReturn($googleUser);

    $response = $this->postJson(route('auth.google.callback'), [
        'code' => 'fake-code',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['user']);

    $this->assertDatabaseHas('users', [
        'email' => 'google@example.com',
    ]);
});
