<?php

namespace App\Http\Controllers;

use App\Http\Filters\QuoteSearchFilter;
use App\Http\Requests\QuoteRequest;
use App\Http\Resources\GetQuotesResource;
use App\Http\Resources\QuoteResource;
use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->header('X-Locale', 'en');
        App::setLocale($locale);

        $quotes = QueryBuilder::for(Quote::class)
            ->with(['movie.user', 'comments.user'])
            ->withCount(['likes', 'comments'])
            ->allowedFilters([
                AllowedFilter::custom('search', new QuoteSearchFilter),
            ])
            ->latest()
            ->paginate(5);

        return GetQuotesResource::collection($quotes);
    }

    public function show(Quote $quote, Request $request)
    {
        $locale = $request->header('X-Locale', 'en');
        App::setLocale($locale);

        $quote->loadCount(['likes', 'comments']);

        return response()->json([
            'quote' => new QuoteResource($quote),
        ]);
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
        return response()->json([
            'quote' => array_merge($quote->toArray(), [
                'likes_count'    => $quote->likes()->count(),
                'comments_count' => $quote->comments()->count(),
                'has_liked'      => $this->isLikedByCurrentUser($quote),
                'comments'       => $quote->comments()->with('user')->latest()->get(),
            ]),
        ]);
    }

    protected function isLikedByCurrentUser(Quote $quote): bool
    {
        return Auth::check() &&
            $quote->likes()
                ->where('user_id', Auth::id())
                ->exists();
    }
}
