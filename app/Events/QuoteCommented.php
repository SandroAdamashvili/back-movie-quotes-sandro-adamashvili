<?php

namespace App\Events;

use App\Models\Comment;
use App\Models\Quote;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QuoteCommented implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public Quote $quote, public int $commentsCount, public Comment $comment) {}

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
        $this->comment->load('user');

        return [
            'quote_id'       => $this->quote->id,
            'comments_count' => $this->commentsCount,
            'comment'        => [
                'id'   => $this->comment->id,
                'text' => $this->comment->text,
                'user' => [
                    'id'     => $this->comment->user->id,
                    'name'   => $this->comment->user->name,
                    'avatar' => $this->comment->user->avatar,
                ],
            ],
        ];
    }

    public function broadcastAs(): string
    {
        return 'QuoteCommented';
    }
}
