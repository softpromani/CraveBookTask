<?php

namespace App\Services;

use App\Models\NewsletterSubscriber;

class NewsletterService
{
    public function subscribe(string $email): NewsletterSubscriber
    {
        $normalizedEmail = strtolower(trim($email));

        return NewsletterSubscriber::query()->firstOrCreate(
            ['email' => $normalizedEmail],
            ['subscribed_at' => now()]
        );
    }
}
