<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreContactInquiryRequest;
use App\Http\Resources\ContactInquiryResource;
use App\Services\ContactInquiryService;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function __construct(
        private readonly ContactInquiryService $inquiryService,
    ) {}

    public function store(StoreContactInquiryRequest $request): JsonResponse
    {
        $inquiry = $this->inquiryService->submit($request->validated());

        return response()->json([
            'message' => 'Thank you! Your message has been sent to our team.',
            'inquiry' => new ContactInquiryResource($inquiry),
        ], 201);
    }
}
