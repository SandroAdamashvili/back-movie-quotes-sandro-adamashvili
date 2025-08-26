<?php

use App\Events\QuoteNotification;
use App\Models\Movie;
use App\Models\Notification;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

uses(RefreshDatabase::class);

test('a notification is created and broadcasted when a quote is liked', function () {
    Event::fake();

    $owner = User::factory()->create();
    $liker = User::factory()->create();

    $movie = Movie::factory()->for($owner)->create();
    $quote = Quote::factory()->for($movie)->create();

    $this->actingAs($liker)
        ->postJson('/api/quotes/' . $quote->id . '/likes')
        ->assertOk();

    $this->assertDatabaseHas('notifications', [
        'user_id'  => $owner->id,
        'quote_id' => $quote->id,
        'actor_id' => $liker->id,
        'type'     => 'like',
    ]);

    $notification = Notification::first();

    Event::assertDispatched(QuoteNotification::class, function ($event) use ($notification) {
        return $event->notification->id === $notification->id;
    });
});

test('a notification is created and broadcasted when a quote is commented', function () {
    Event::fake();

    $owner = User::factory()->create();
    $commenter = User::factory()->create();

    $movie = Movie::factory()->for($owner)->create();
    $quote = Quote::factory()->for($movie)->create();

    $this->actingAs($commenter)
        ->postJson('/api/quotes/' . $quote->id . '/comments', [
            'text' => 'new comment',
        ])
        ->assertCreated();

    $this->assertDatabaseHas('notifications', [
        'user_id'  => $owner->id,
        'quote_id' => $quote->id,
        'actor_id' => $commenter->id,
        'type'     => 'comment',
    ]);

    $notification = Notification::first();

    Event::assertDispatched(QuoteNotification::class, function ($event) use ($notification) {
        return $event->notification->id === $notification->id;
    });
});
