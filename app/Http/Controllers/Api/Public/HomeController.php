<?php

namespace App\Http\Controllers\Api\Public;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Http\Resources\PromotionPlanResource;
use App\Models\Book;
use App\Models\PromotionPlan;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    public function index(): JsonResponse
    {
        $featuredBooks = Book::query()
            ->with('author')
            ->where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

        if ($featuredBooks->isEmpty()) {
            $featuredBooks = Book::query()
                ->with('author')
                ->latest()
                ->take(4)
                ->get();
        }

        $plans = PromotionPlan::query()->orderBy('price')->get();

        return response()->json([
            'featured_books' => BookResource::collection($featuredBooks),
            'promotion_plans' => PromotionPlanResource::collection($plans),
            'stats' => [
                'books_count' => Book::query()->count(),
                'authors_count' => User::query()->where('role', UserRole::Author)->count(),
                'plans_count' => $plans->count(),
            ],
        ]);
    }
}
