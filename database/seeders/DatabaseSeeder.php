<?php

namespace Database\Seeders;

use App\Enums\InquiryStatus;
use App\Enums\PromotionOrderStatus;
use App\Enums\UserRole;
use App\Models\Book;
use App\Models\ContactInquiry;
use App\Models\NewsletterSubscriber;
use App\Models\PromotionOrder;
use App\Models\PromotionPlan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@cravebooks.com'],
            [
                'name' => 'CraveBooks Admin',
                'password' => Hash::make('Password123!'),
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );

        $this->call(PromotionPlanSeeder::class);

        $elena = User::query()->updateOrCreate(
            ['email' => 'elena@cravebooks.com'],
            [
                'name' => 'Elena Vance',
                'password' => Hash::make('Password123!'),
                'role' => UserRole::Author,
                'email_verified_at' => now(),
            ]
        );

        $marcus = User::query()->updateOrCreate(
            ['email' => 'marcus@cravebooks.com'],
            [
                'name' => 'Marcus Thorne',
                'password' => Hash::make('Password123!'),
                'role' => UserRole::Author,
                'email_verified_at' => now(),
            ]
        );

        $sampleBooks = [
            [
                'author' => $elena,
                'title' => 'The Glass Cartographer',
                'description' => 'In a drowned archipelago where maps shift with every tide, an apprentice glassmaker discovers an atlas etched into storm-blown crystal—and the forgotten empire buried beneath the sea.',
                'price' => 14.99,
                'is_featured' => true,
                'cover_file' => 'covers/glass-cartographer.svg',
                'palette' => ['#0f172a', '#0284c7', '#38bdf8'],
                'subtitle' => 'A Novel of Tides & Memory',
            ],
            [
                'author' => $elena,
                'title' => 'Letters from Winterhaven',
                'description' => 'Forty years of unsent letters tucked inside an antique writing desk unravel a wartime promise between two lighthouse keepers on opposite sides of the North Sea.',
                'price' => 12.50,
                'is_featured' => true,
                'cover_file' => 'covers/winterhaven.svg',
                'palette' => ['#1e1b4b', '#6366f1', '#c7d2fe'],
                'subtitle' => 'Historical Fiction',
            ],
            [
                'author' => $marcus,
                'title' => 'Pragmatic Systems Architecture',
                'description' => 'A practical field guide for engineers scaling real-world web platforms—covering domain boundaries, resilient queues, caching strategies, and zero-downtime migrations.',
                'price' => 29.00,
                'is_featured' => true,
                'cover_file' => 'covers/systems-architecture.svg',
                'palette' => ['#064e3b', '#10b981', '#a7f3d0'],
                'subtitle' => 'Engineering Playbook',
            ],
            [
                'author' => $marcus,
                'title' => 'Midnight at Observatory Hill',
                'description' => 'When an anomalous radio pulse echoes from deep space, astronomer Dr. Aris Mercer has seventy-two hours to decode the signal before a private syndicate silences the array.',
                'price' => 16.99,
                'is_featured' => true,
                'cover_file' => 'covers/observatory-hill.svg',
                'palette' => ['#31102f', '#db2777', '#fbcfe8'],
                'subtitle' => 'Sci-Fi Thriller',
            ],
            [
                'author' => $elena,
                'title' => 'The Saffron Orchard',
                'description' => 'Three generations of women rebuild a terraced mountain farm in northern Spain, discovering recipes, rivalries, and resilience rooted deep in the autumn soil.',
                'price' => 11.99,
                'is_featured' => false,
                'cover_file' => 'covers/saffron-orchard.svg',
                'palette' => ['#451a03', '#d97706', '#fde68a'],
                'subtitle' => 'Contemporary Drama',
            ],
            [
                'author' => $marcus,
                'title' => 'Quiet Habits of Deep Focus',
                'description' => 'Actionable rituals for writers, founders, and makers seeking sustained creative flow without burnout in an always-online world.',
                'price' => 18.00,
                'is_featured' => false,
                'cover_file' => 'covers/deep-focus.svg',
                'palette' => ['#18181b', '#f97316', '#fed7aa'],
                'subtitle' => 'Productivity & Craft',
            ],
        ];

        $createdBooks = [];

        foreach ($sampleBooks as $item) {
            $svg = $this->makeBookCoverSvg(
                $item['title'],
                $item['author']->name,
                $item['subtitle'],
                $item['palette']
            );
            Storage::disk('public')->put($item['cover_file'], $svg);

            $createdBooks[] = Book::query()->updateOrCreate(
                [
                    'author_id' => $item['author']->id,
                    'title' => $item['title'],
                ],
                [
                    'description' => $item['description'],
                    'cover_image' => $item['cover_file'],
                    'price' => $item['price'],
                    'is_featured' => $item['is_featured'],
                ]
            );
        }

        $plans = PromotionPlan::query()->orderBy('price')->get();

        if ($plans->count() >= 3 && count($createdBooks) >= 3) {
            PromotionOrder::query()->firstOrCreate(
                ['payment_reference' => 'DEMO-SEED-1001'],
                [
                    'author_id' => $elena->id,
                    'book_id' => $createdBooks[0]->id,
                    'promotion_plan_id' => $plans[1]->id,
                    'promotion_date' => now()->addDays(5)->toDateString(),
                    'amount' => $plans[1]->price,
                    'status' => PromotionOrderStatus::Confirmed,
                    'payment_provider' => 'demo',
                    'paid_at' => now()->subDays(1),
                ]
            );

            PromotionOrder::query()->firstOrCreate(
                ['payment_reference' => 'DEMO-SEED-1002'],
                [
                    'author_id' => $marcus->id,
                    'book_id' => $createdBooks[2]->id,
                    'promotion_plan_id' => $plans[3]->id ?? $plans->last()->id,
                    'promotion_date' => now()->addDays(10)->toDateString(),
                    'amount' => ($plans[3] ?? $plans->last())->price,
                    'status' => PromotionOrderStatus::Scheduled,
                    'payment_provider' => 'demo',
                    'paid_at' => now()->subHours(12),
                ]
            );

            PromotionOrder::query()->firstOrCreate(
                ['payment_reference' => 'DEMO-SEED-1003'],
                [
                    'author_id' => $elena->id,
                    'book_id' => $createdBooks[1]->id,
                    'promotion_plan_id' => $plans[0]->id,
                    'promotion_date' => now()->subDays(3)->toDateString(),
                    'amount' => $plans[0]->price,
                    'status' => PromotionOrderStatus::Completed,
                    'payment_provider' => 'demo',
                    'paid_at' => now()->subDays(6),
                ]
            );
        }

        ContactInquiry::query()->firstOrCreate(
            ['email' => 'claire.bennett@example.com', 'name' => 'Claire Bennett'],
            [
                'message' => 'Hello! I am launching a sci-fi trilogy next month and would love to know if bundle editions qualify for the Bestseller Launch Campaign.',
                'status' => InquiryStatus::Pending,
            ]
        );

        ContactInquiry::query()->firstOrCreate(
            ['email' => 'david.kim@example.com', 'name' => 'David Kim'],
            [
                'message' => 'Can authors update a book cover image after a promotion slot has already been scheduled?',
                'status' => InquiryStatus::Replied,
                'admin_reply' => 'Hi David! Yes, you can update your book cover and blurb anytime from your Author Dashboard before the campaign goes live.',
                'replied_by' => $admin->id,
                'replied_at' => now()->subDay(),
            ]
        );

        $subscribers = [
            'reader.amy@example.com',
            'bookclub.noah@example.com',
            'liam.patel@example.com',
            'sophia.chen@example.com',
        ];

        foreach ($subscribers as $index => $email) {
            NewsletterSubscriber::query()->firstOrCreate(
                ['email' => $email],
                ['subscribed_at' => now()->subDays($index + 1)]
            );
        }
    }

    /**
     * @param  array{0: string, 1: string, 2: string}  $palette
     */
    private function makeBookCoverSvg(string $title, string $author, string $subtitle, array $palette): string
    {
        [$bg, $accent, $highlight] = $palette;
        $safeTitle = htmlspecialchars($title, ENT_XML1);
        $safeAuthor = htmlspecialchars($author, ENT_XML1);
        $safeSubtitle = htmlspecialchars($subtitle, ENT_XML1);

        $words = explode(' ', $safeTitle);
        $lines = [];
        $current = '';
        foreach ($words as $word) {
            if (strlen($current.' '.$word) > 16 && $current !== '') {
                $lines[] = trim($current);
                $current = $word;
            } else {
                $current .= ' '.$word;
            }
        }
        if (trim($current) !== '') {
            $lines[] = trim($current);
        }

        $titleSvg = '';
        foreach (array_slice($lines, 0, 4) as $i => $line) {
            $y = 195 + ($i * 44);
            $titleSvg .= "<text x=\"44\" y=\"{$y}\" fill=\"#ffffff\" font-family=\"Georgia, serif\" font-size=\"32\" font-weight=\"700\">{$line}</text>";
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 560" width="400" height="560">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$bg}" />
      <stop offset="100%" stop-color="{$accent}" stop-opacity="0.85" />
    </linearGradient>
  </defs>
  <rect width="400" height="560" rx="16" fill="url(#bg)" />
  <circle cx="330" cy="110" r="110" fill="{$highlight}" fill-opacity="0.14" />
  <circle cx="70" cy="470" r="140" fill="{$accent}" fill-opacity="0.22" />
  <rect x="28" y="28" width="344" height="504" rx="10" fill="none" stroke="{$highlight}" stroke-opacity="0.35" stroke-width="1.5" />
  <text x="44" y="78" fill="{$highlight}" font-family="system-ui, sans-serif" font-size="13" font-weight="600" letter-spacing="2.5">CRAVEBOOKS EDITION</text>
  <line x1="44" y1="98" x2="128" y2="98" stroke="{$highlight}" stroke-width="2" />
  {$titleSvg}
  <text x="44" y="395" fill="{$highlight}" font-family="system-ui, sans-serif" font-size="15" opacity="0.9">{$safeSubtitle}</text>
  <line x1="44" y1="458" x2="356" y2="458" stroke="#ffffff" stroke-opacity="0.2" stroke-width="1" />
  <text x="44" y="492" fill="#ffffff" font-family="system-ui, sans-serif" font-size="17" font-weight="600">{$safeAuthor}</text>
</svg>
SVG;
    }
}
