<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quote>
 */
class QuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'movie_id' => 5,
            'text'     => [
                'en' => $this->faker->sentence(3),
                'ka' => '"სიყ­ვა­რუ­ლი ვერ­ტი­კა­ლუ­რია და ბრუნ­ვა­დი"',
            ],
            'image' => 'https://dummyimage.com/600x400/d134d1/ffffff.png&text=hi',
        ];
    }
}
