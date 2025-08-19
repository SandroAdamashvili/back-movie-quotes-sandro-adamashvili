<?php

namespace App\Http\Controllers;

use App\Events\QuoteCommented;
use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Quote;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(CommentRequest $request, Quote $quote)
    {
        $user = Auth::user();

        $validated = $request->validated();

        $comment = Comment::create([
            'quote_id' => $quote->id,
            'user_id'  => $request->user()->id,
            'text'     => $validated['text'],
        ]);

        $quote->notifyOwner($user, 'comment');

        $quote = Quote::withCount('comments')->find($quote->id);
        QuoteCommented::dispatch($quote, $quote->comments_count, $comment);

        return response()->json([
            'message' => 'Comment created successfully.',
            'comment' => $comment,
        ], 201);
    }
}
