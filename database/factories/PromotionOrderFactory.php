<?php

namespace Database\Factories;

use App\Enums\PromotionOrderStatus;
use App\Models\Book;
use App\Models\PromotionOrder;
use App\Models\PromotionPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PromotionOrder>
 */
class PromotionOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'author_id' => User::factory()->author(),
            'book_id' => Book::factory(),
            'promotion_plan_id' => PromotionPlan::factory(),
            'promotion_date' => now()->addDays(7)->toDateString(),
            'amount' => 59.00,
            'status' => PromotionOrderStatus::Confirmed,
            'payment_provider' => 'demo',
            'payment_reference' => 'DEMO-'.strtoupper(fake()->bothify('????????')),
            'paid_at' => now(),
        ];
    }
}
