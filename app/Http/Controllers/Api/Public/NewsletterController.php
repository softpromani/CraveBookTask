<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\SubscribeNewsletterRequest;
use App\Http\Resources\NewsletterSubscriberResource;
use App\Services\NewsletterService;
use Illuminate\Http\JsonResponse;

class NewsletterController extends Controller
{
    public function __construct(
        private readonly NewsletterService $newsletterService,
    ) {}

    public function store(SubscribeNewsletterRequest $request): JsonResponse
    {
        $subscriber = $this->newsletterService->subscribe($request->string('email')->toString());

        return response()->json([
            'message' => 'You are subscribed to the CraveBooks weekly reader newsletter!',
            'subscriber' => new NewsletterSubscriberResource($subscriber),
        ], 201);
    }
}
