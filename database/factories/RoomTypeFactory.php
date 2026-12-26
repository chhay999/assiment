<?php

namespace Database\Factories;

use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomType>
 */
class RoomTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'thumbnail' => 'room-types/example.jpg',
            'price' => fake()->randomFloat(2, 20, 300),
            'name' => fake()->randomElement(['Single', 'Double', 'Suite']),
            'star' => fake()->numberBetween(1, 5),
            'accessories' => ['Wifi' => 'Yes'],
            'description' => fake()->sentence(),
        ];
    }
}
