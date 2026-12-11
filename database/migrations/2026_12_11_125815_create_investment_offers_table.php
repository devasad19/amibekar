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
Schema::create('investment_offers', function (Blueprint $table) {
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

    $table->decimal('investment_min', 14, 2)->nullable();
    $table->decimal('investment_max', 14, 2);

    $table->string('investment_type', 50)->nullable();
    // equity, profit_share, partnership, loan_free etc.

    $table->string('location')->nullable();

    $table->text('investment_terms')->nullable();
    $table->longText('description');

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
        Schema::dropIfExists('investment_offers');
    }
};
