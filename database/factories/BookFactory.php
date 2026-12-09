<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        $stock = fake()->numberBetween(5, 20);

        return [
            'category_id' => Category::factory(),
            'shelf_id' => Shelf::factory(),
            'code' => strtoupper(fake()->unique()->bothify('BK-####')),
            'isbn' => fake()->unique()->isbn13(),
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'publisher' => fake()->company(),
            'publication_year' => fake()->year(),
            'stock_total' => $stock,
            'stock_available' => $stock,
        ];
    }
}
