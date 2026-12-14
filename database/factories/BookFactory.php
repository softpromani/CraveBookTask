<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'author_id' => User::factory()->author(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraphs(2, true),
            'cover_image' => null,
            'price' => fake()->randomFloat(2, 4.99, 29.99),
            'is_featured' => false,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
