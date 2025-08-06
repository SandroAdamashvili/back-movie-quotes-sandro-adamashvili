<?php

namespace App\Http\Controllers;

use App\Http\Resources\MovieResource;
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
}
