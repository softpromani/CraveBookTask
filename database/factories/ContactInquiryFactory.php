<?php

namespace Database\Factories;

use App\Enums\InquiryStatus;
use App\Models\ContactInquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactInquiry>
 */
class ContactInquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'message' => fake()->paragraph(),
            'status' => InquiryStatus::Pending,
            'admin_reply' => null,
            'replied_by' => null,
            'replied_at' => null,
        ];
    }
}
