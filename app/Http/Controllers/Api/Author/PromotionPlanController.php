<?php

namespace App\Http\Controllers\Api\Author;

use App\Http\Controllers\Controller;
use App\Http\Resources\PromotionPlanResource;
use App\Models\PromotionPlan;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PromotionPlanController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $plans = PromotionPlan::query()->orderBy('price')->get();

        return PromotionPlanResource::collection($plans);
    }
}
