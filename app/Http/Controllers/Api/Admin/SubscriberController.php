<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\NewsletterSubscriberResource;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SubscriberController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $subscribers = NewsletterSubscriber::query()
            ->orderByDesc('subscribed_at')
            ->get();

        return NewsletterSubscriberResource::collection($subscribers);
    }
}
