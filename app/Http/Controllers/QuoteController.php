<?php

namespace App\Http\Controllers;

use App\Http\Filters\QuoteSearchFilter;
use App\Http\Requests\QuoteRequest;
use App\Http\Resources\GetQuotesResource;
use App\Models\Quote;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class QuoteController extends Controller
{
    public function index()
    {
        $quotes = QueryBuilder::for(Quote::class)
            ->with(['movie.user', 'comments.user', 'likes'])
            ->withCount(['likes', 'comments'])
            ->allowedFilters([
                AllowedFilter::custom('search', new QuoteSearchFilter),
            ])
            ->latest()
            ->paginate(5);

        return GetQuotesResource::collection($quotes);
    }

    public function store(QuoteRequest $request)
    {
        $validated = $request->validated();

        $quote = Quote::create($validated);

        if ($request->hasFile('image')) {
            $quote
                ->addMediaFromRequest('image')
                ->toMediaCollection('image');

            $quote->image = $quote->getFirstMediaUrl('image');
            $quote->save();
        }
    }

    public function update(Quote $quote, QuoteRequest $request)
    {
        $validated = $request->validated();

        $quote->update($validated);

        if ($request->hasFile('image')) {
            $quote->clearMediaCollection('image');
            $quote->addMediaFromRequest('image')->toMediaCollection('image');

            $quote->image = $quote->getFirstMediaUrl('image');
            $quote->save();
        }
    }

    public function destroy(Quote $quote)
    {
        if ($quote->movie->user_id !== Auth::user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $quote->delete();
    }

    public function viewQuote(Quote $quote)
    {
        $quote->load(['likes', 'comments.user']);

        return response()->json([
            'quote' => array_merge($quote->toArray(), [
                'likes_count'    => $quote->likes->count(),
                'comments_count' => $quote->comments->count(),
                'has_liked'      => $this->isLikedByCurrentUser($quote),
                'comments'       => $quote->comments,
            ]),
        ]);
    }

    protected function isLikedByCurrentUser(Quote $quote): bool
    {
        return $quote->likes->contains('user_id', Auth::id());
    }
}
