<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ShelfFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('RAK-##?')),
            'location' => 'Lantai '.fake()->numberBetween(1, 3),
            'capacity' => fake()->numberBetween(50, 200),
            'status' => true,
        ];
    }
}
