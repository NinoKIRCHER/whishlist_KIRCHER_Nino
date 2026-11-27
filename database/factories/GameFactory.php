<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class GameFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => ucwords(fake()->words(rand(2, 4), true)),
            'synopsis' => fake()->paragraph(3),
            'release_year' => fake()->numberBetween(2010, 2026),
            'rating' => fake()->randomFloat(1, 5.5, 9.9),
            'playtime_hours' => fake()->numberBetween(5, 180),
            'cover_url' => 'https://via.assets.so/game.png?id=' . fake()->unique()->numberBetween(7, 100) . '&q=95&w=300&h=450&fit=cover',
            'featured' => false,
            'status' => fake()->randomElement(['released', 'upcoming', 'early_access']),
            'category_id' => Category::factory(),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured' => true,
        ]);
    }
}
