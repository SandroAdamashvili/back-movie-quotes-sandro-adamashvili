<?php

namespace App\Http\Controllers;

use App\Genre;
use App\Http\Requests\StoreMovieRequest;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->header('X-Locale', 'en');
        App::setLocale($locale);

        $movies = $request->user()->movies()->get();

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

    public function genres()
    {
        return response()->json([
            'genres' => Genre::values(),
        ]);
    }
}
