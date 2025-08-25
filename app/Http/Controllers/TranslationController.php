<?php

namespace App\Http\Controllers;

class TranslationController extends Controller
{
    public function __invoke(string $locale)
    {
        $allowed = ['en', 'ka'];
        if (! in_array($locale, $allowed)) {
            $locale = 'en';
        }

        $path = resource_path("lang/{$locale}");
        $filesToLoad = ['common', 'validations', 'landing', 'profile', 'modals', 'movie-detail', 'movies', 'news-feed'];

        $messages = [];

        foreach ($filesToLoad as $fileName) {
            $filePath = "{$path}/{$fileName}.json";
            if (file_exists($filePath)) {
                $messages[$fileName] = json_decode(file_get_contents($filePath), true);
            }
        }

        return response()->json($messages);
    }
}
