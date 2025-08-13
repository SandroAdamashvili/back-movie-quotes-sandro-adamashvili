<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class QuoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->isMethod('post')) {
            return Auth::check();
        }

        $quote = $this->route('quote');

        return $quote && $quote->movie->user_id === Auth::id();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'movie_id' => ['required', 'exists:movies,id'],
            'text'     => ['required', 'array'],
            'text.en'  => ['required', 'string', 'max:1000'],
            'text.ka'  => ['required', 'string', 'max:1000'],
            'image'    => ['nullable', 'image', 'max:2048'],
        ];
    }
}
