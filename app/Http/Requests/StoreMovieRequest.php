<?php

namespace App\Http\Requests;

use App\Genre;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreMovieRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->isMethod('post')) {
            return Auth::check();
        }

        $movie = $this->route('movie');

        return $movie && $movie->user_id === Auth::id();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'    => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.ka' => ['required', 'string', 'max:255'],

            'release_year' => ['required', 'integer', 'min:1888', 'max:' . now()->year],

            'description'    => ['required', 'array'],
            'description.en' => ['required', 'string', 'max:1000'],
            'description.ka' => ['required', 'string', 'max:1000'],

            'director'    => ['required', 'array'],
            'director.en' => ['required', 'string', 'max:255'],
            'director.ka' => ['required', 'string', 'max:255'],

            'genres'   => ['required', 'array', 'min:1'],
            'genres.*' => ['required', 'string', Rule::in(Genre::values())],

            'poster' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
