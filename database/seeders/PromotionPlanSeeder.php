<?php

namespace Database\Seeders;

use App\Models\PromotionPlan;
use Illuminate\Database\Seeder;

class PromotionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Newsletter Spotlight',
                'slug' => 'newsletter-spotlight',
                'description' => 'Feature your book in our weekly curated digest sent to thousands of avid fiction and non-fiction readers.',
                'price' => 29.00,
                'badge' => 'Starter',
                'features' => [
                    '1x placement in Weekly CraveBooks Digest',
                    'Book cover, blurb & direct purchase link',
                    'Ideal for backlist & indie releases',
                ],
            ],
            [
                'name' => 'Homepage Banner Boost',
                'slug' => 'homepage-banner-boost',
                'description' => 'High-visibility 48-hour featured showcase at the top of the CraveBooks discovery catalog.',
                'price' => 59.00,
                'badge' => 'Most Popular',
                'features' => [
                    '48-hour Featured Shelf placement on Home',
                    'Priority catalog listing badge',
                    'Included in mid-week reader alert',
                ],
            ],
            [
                'name' => 'Social & Reader Blast',
                'slug' => 'social-reader-blast',
                'description' => 'Coordinated multi-channel campaign combining newsletter spotlight, featured shelf, and genre-targeted reader outreach.',
                'price' => 89.00,
                'badge' => 'Best Value',
                'features' => [
                    '3-day Featured Catalog placement',
                    'Dedicated genre-segmented email push',
                    'Author spotlight card on Book Detail',
                ],
            ],
            [
                'name' => 'Bestseller Launch Campaign',
                'slug' => 'bestseller-launch-campaign',
                'description' => 'Full 7-day flagship promotion designed for new launches, box sets, and price-drop events.',
                'price' => 149.00,
                'badge' => 'Flagship',
                'features' => [
                    '7-day Hero & Featured Catalog takeover',
                    'Solo dedicated email blast to top readers',
                    'Launch week priority editorial support',
                ],
            ],
        ];

        foreach ($plans as $plan) {
            PromotionPlan::query()->updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
