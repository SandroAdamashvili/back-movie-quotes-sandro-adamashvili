<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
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
