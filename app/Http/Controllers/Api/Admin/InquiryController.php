<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReplyContactInquiryRequest;
use App\Http\Resources\ContactInquiryResource;
use App\Models\ContactInquiry;
use App\Services\ContactInquiryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InquiryController extends Controller
{
    public function __construct(
        private readonly ContactInquiryService $inquiryService,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $inquiries = ContactInquiry::query()
            ->with('replier')
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->get();

        return ContactInquiryResource::collection($inquiries);
    }

    public function reply(ReplyContactInquiryRequest $request, ContactInquiry $inquiry): JsonResponse
    {
        $updated = $this->inquiryService->reply(
            $inquiry,
            $request->user(),
            $request->string('reply')->toString()
        );

        return response()->json([
            'message' => 'Reply emailed and inquiry marked as Replied.',
            'inquiry' => new ContactInquiryResource($updated),
        ]);
    }
}
