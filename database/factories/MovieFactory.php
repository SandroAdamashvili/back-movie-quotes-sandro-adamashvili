<?php

namespace Database\Factories;

use App\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 9,
            'title'   => [
                'en' => $this->faker->sentence(3),
                'ka' => 'მატრიცა',
            ],
            'release_year' => $this->faker->year(),
            'poster'       => 'https://dummyimage.com/600x400/d134d1/ffffff.png&text=hi',
            'genres'       => $this->faker->randomElements(Genre::values(), rand(1, 3)),
            'description'  => [
                'en' => $this->faker->paragraph(),
                'ka' => 'უმაგრესი ფილმია',
            ],
            'director' => [
                'en' => $this->faker->name(),
                'ka' => 'ლილი და ლანა ვაჩოვსკები',
            ],
        ];
    }
}
