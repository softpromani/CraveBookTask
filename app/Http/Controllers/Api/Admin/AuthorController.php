<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Resources\AuthorSummaryResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AuthorController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $authors = User::query()
            ->where('role', UserRole::Author)
            ->withCount(['books', 'promotionOrders'])
            ->latest()
            ->get();

        return AuthorSummaryResource::collection($authors);
    }
}
