<?php

namespace Database\Factories;

use App\Models\PromotionPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PromotionPlan>
 */
class PromotionPlanFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(10),
            'price' => fake()->randomElement([29.00, 59.00, 89.00, 149.00]),
            'features' => [
                'Featured placement',
                'Reader newsletter inclusion',
                'Campaign analytics summary',
            ],
            'badge' => null,
        ];
    }
}
