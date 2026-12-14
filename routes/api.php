<?php

use App\Http\Controllers\Api\Admin\AuthorController as AdminAuthorController;
use App\Http\Controllers\Api\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Author\BookController as AuthorBookController;
use App\Http\Controllers\Api\Author\PromotionOrderController as AuthorPromotionOrderController;
use App\Http\Controllers\Api\Author\PromotionPlanController as AuthorPromotionPlanController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\Public\BookController as PublicBookController;
use App\Http\Controllers\Api\Public\ContactController as PublicContactController;
use App\Http\Controllers\Api\Public\HomeController as PublicHomeController;
use App\Http\Controllers\Api\Public\NewsletterController as PublicNewsletterController;
use Illuminate\Support\Facades\Route;

// Public endpoints
Route::get('/home', [PublicHomeController::class, 'index']);
Route::get('/books', [PublicBookController::class, 'index']);
Route::get('/books/{book}', [PublicBookController::class, 'show']);
Route::post('/contact', [PublicContactController::class, 'store']);
Route::post('/newsletter/subscribe', [PublicNewsletterController::class, 'store']);

// Auth endpoints
Route::prefix('auth')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// Profile & password management (authenticated authors & admins)
Route::prefix('profile')
    ->middleware('auth:sanctum')
    ->group(function (): void {
        Route::get('/', [ProfileController::class, 'show']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::post('/', [ProfileController::class, 'update']);
        Route::put('/password', [ProfileController::class, 'updatePassword']);
    });

// Author endpoints
Route::prefix('author')
    ->middleware(['auth:sanctum', 'role:author'])
    ->group(function (): void {
        Route::get('/books', [AuthorBookController::class, 'index']);
        Route::post('/books', [AuthorBookController::class, 'store']);
        Route::get('/books/{book}', [AuthorBookController::class, 'show']);
        Route::put('/books/{book}', [AuthorBookController::class, 'update']);
        Route::post('/books/{book}', [AuthorBookController::class, 'update']);
        Route::delete('/books/{book}', [AuthorBookController::class, 'destroy']);

        Route::get('/promotion-plans', [AuthorPromotionPlanController::class, 'index']);
        Route::get('/promotions', [AuthorPromotionOrderController::class, 'index']);
        Route::get('/checkout/config', [AuthorPromotionOrderController::class, 'paymentConfig']);
        Route::post('/checkout', [AuthorPromotionOrderController::class, 'store']);
        Route::post('/checkout/stripe/verify', [AuthorPromotionOrderController::class, 'verifyStripe']);
    });

// Admin endpoints
Route::prefix('admin')
    ->middleware(['auth:sanctum', 'role:admin'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);
        Route::get('/authors', [AdminAuthorController::class, 'index']);
        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::get('/inquiries', [AdminInquiryController::class, 'index']);
        Route::post('/inquiries/{inquiry}/reply', [AdminInquiryController::class, 'reply']);
        Route::get('/subscribers', [AdminSubscriberController::class, 'index']);
    });
