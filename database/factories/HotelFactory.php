<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Hotel>
 */
class HotelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company() . 'Hotel',
            'address' => fake()->city(),
            'description' => fake()->realText(100),
            'rating' => fake()->numberBetween(2,5),
            'image' => null
        ];
    }
}
