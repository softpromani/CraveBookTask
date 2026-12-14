<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\InquiryStatus;
use App\Enums\PromotionOrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\ContactInquiry;
use App\Models\NewsletterSubscriber;
use App\Models\PromotionOrder;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $paidStatuses = [
            PromotionOrderStatus::Confirmed->value,
            PromotionOrderStatus::Scheduled->value,
            PromotionOrderStatus::Completed->value,
        ];

        return response()->json([
            'stats' => [
                'authors_count' => User::query()->where('role', UserRole::Author)->count(),
                'books_count' => Book::query()->count(),
                'orders_count' => PromotionOrder::query()->count(),
                'total_revenue' => (float) PromotionOrder::query()
                    ->whereIn('status', $paidStatuses)
                    ->sum('amount'),
                'pending_inquiries_count' => ContactInquiry::query()
                    ->where('status', InquiryStatus::Pending)
                    ->count(),
                'subscribers_count' => NewsletterSubscriber::query()->count(),
            ],
        ]);
    }
}
