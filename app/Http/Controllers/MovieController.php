<?php

namespace App\Http\Controllers;

use App\Genre;
use App\Http\Requests\StoreMovieRequest;
use App\Http\Resources\MovieResource;
use App\Http\Resources\QuoteResource;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->header('X-Locale', 'en');
        App::setLocale($locale);

        $movies = QueryBuilder::for(Movie::class)
            ->where('user_id', $request->user()->id)
            ->allowedFilters([
                AllowedFilter::callback('title', function ($query, $value) use ($locale) {
                    if ($value === '') {
                        return;
                    }

                    $query->where("title->{$locale}", 'LIKE', '%' . $value . '%');
                }),
            ])
            ->latest()
            ->get();

        return response()->json([
            'movies'      => MovieResource::collection($movies),
            'movie_count' => $movies->count(),
        ]);
    }

    public function store(StoreMovieRequest $request)
    {
        $validated = $request->validated();

        $movie = Movie::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        if ($request->hasFile('poster')) {
            $movie
                ->addMediaFromRequest('poster')
                ->toMediaCollection('poster');

            $movie->poster = $movie->getFirstMediaUrl('poster');
            $movie->save();
        }
    }

    public function show(Movie $movie, Request $request)
    {
        $locale = $request->header('X-Locale', 'en');
        App::setLocale($locale);

        $movie = Movie::with(['quotes' => fn($q) => $q->latest()])->findOrFail($movie->id);

        return response()->json([
            'movie' => new MovieResource($movie),
            'quotes' => QuoteResource::collection($movie->quotes),
        ]);
    }

    public function destroy(Movie $movie)
    {
        if ($movie->user_id !== Auth::user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $movie->delete();
    }

    public function update(Movie $movie, StoreMovieRequest $request)
    {
        if ($movie->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        ray($request);

        $validated = $request->validated();

        $movie->update($validated);

        if ($request->hasFile('poster')) {
            $movie->clearMediaCollection('poster');
            $movie->addMediaFromRequest('poster')->toMediaCollection('poster');

            $movie->poster = $movie->getFirstMediaUrl('poster');
            $movie->save();
        }
    }

    public function getMovie(Movie $movie)
    {
        return response()->json([
            'movie' => $movie,
        ]);
    }

    public function genres()
    {
        return response()->json([
            'genres' => Genre::values(),
        ]);
    }
}
