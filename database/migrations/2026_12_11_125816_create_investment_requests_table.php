<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('investment_requests', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('category_id')
        ->nullable()
        ->constrained('categories')
        ->nullOnDelete();

    $table->string('title', 200);
    $table->string('slug')->unique();

    $table->string('business_name', 200)->nullable();

    $table->decimal('amount_required', 14, 2);

    $table->string('location')->nullable();

    $table->string('business_stage', 50)->nullable();
    // idea, startup, running, expansion

    $table->string('investment_model', 50)->nullable();
    // equity, profit_share, partnership

    $table->decimal('offered_equity_percentage', 5, 2)->nullable();
    $table->decimal('offered_profit_share', 5, 2)->nullable();

    $table->longText('business_description');

    $table->text('fund_usage')->nullable();

    $table->date('application_deadline')->nullable();

    $table->string('status', 20)->default('draft');
    // draft, published, paused, closed

    $table->unsignedInteger('views')->default(0);
    $table->timestamp('published_at')->nullable();

    $table->timestamps();
    $table->softDeletes();

    $table->index(['user_id', 'status']);
    $table->index(['category_id', 'status']);
    $table->index(['status', 'published_at']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investment_requests');
    }
};
