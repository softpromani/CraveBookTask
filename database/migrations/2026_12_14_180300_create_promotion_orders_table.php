<?php

use App\Enums\PromotionOrderStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotion_orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->foreignId('promotion_plan_id')->constrained('promotion_plans')->restrictOnDelete();
            $table->date('promotion_date')->index();
            $table->decimal('amount', 10, 2);
            $table->string('status', 30)->default(PromotionOrderStatus::Pending->value)->index();
            $table->string('payment_provider', 30)->default('demo');
            $table->string('payment_reference')->nullable()->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotion_orders');
    }
};
