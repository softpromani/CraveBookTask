<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PromotionOrderResource;
use App\Models\PromotionOrder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $orders = PromotionOrder::query()
            ->with(['author', 'book', 'plan'])
            ->latest()
            ->get();

        return PromotionOrderResource::collection($orders);
    }
}
