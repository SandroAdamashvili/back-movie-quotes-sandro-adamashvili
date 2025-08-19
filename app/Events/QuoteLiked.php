<?php

namespace App\Events;

use App\Models\Quote;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QuoteLiked implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public Quote $quote, public int $likesCount, public int $userId) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('quotes'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'quote_id'    => $this->quote->id,
            'user_id'     => $this->userId,
            'likes_count' => $this->likesCount,
        ];
    }

    public function broadcastAs(): string
    {
        return 'QuoteLiked';
    }
}
