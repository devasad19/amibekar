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

Schema::create('courses', function (Blueprint $table) {
    $table->id();

    $table->foreignId('trainer_id')
        ->constrained('users')
        ->cascadeOnDelete();

    $table->foreignId('category_id')
        ->nullable()
        ->constrained('categories')
        ->nullOnDelete();

    $table->string('title');
    $table->string('slug')->unique();
    $table->string('short_description', 500)->nullable();
    $table->longText('description')->nullable();

    $table->string('course_level')->default('beginner');
    $table->string('course_type')->default('recorded');
    $table->string('language')->default('bn');

    $table->decimal('price', 12, 2)->default(0);
    $table->decimal('discount_price', 12, 2)->nullable();

    $table->string('thumbnail')->nullable();
    $table->unsignedInteger('duration_minutes')->default(0);

    $table->string('status')->default('draft');
    $table->timestamp('published_at')->nullable();

    $table->unsignedInteger('views')->default(0);

    $table->timestamps();
    $table->softDeletes();

    $table->index(['trainer_id', 'status']);
    $table->index(['category_id', 'status']);
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
