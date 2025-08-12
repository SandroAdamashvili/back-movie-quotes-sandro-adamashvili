<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Quote;

class CommentController extends Controller
{
    public function store(CommentRequest $request, Quote $quote)
    {
        $validated = $request->validated();

        $comment = Comment::create([
            'quote_id' => $quote->id,
            'user_id'  => $request->user()->id,
            'text'     => $validated['text'],
        ]);

        return response()->json([
            'message' => 'Comment created successfully.',
            'comment' => $comment,
        ], 201);
    }
}
