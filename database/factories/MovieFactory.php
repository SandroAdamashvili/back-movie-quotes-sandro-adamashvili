<?php

namespace Database\Factories;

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
            'genre'        => $this->faker->randomElement(['Action', 'Drama', 'Comedy', 'Sci-Fi']),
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
