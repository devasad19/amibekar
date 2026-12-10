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

Schema::create('course_lesson_progress', function (Blueprint $table) {
    $table->id();

    $table->foreignId('lesson_id')
        ->constrained('course_lessons')
        ->cascadeOnDelete();

    $table->foreignId('user_id')
        ->constrained('users')
        ->cascadeOnDelete();

    $table->boolean('is_completed')->default(false);
    $table->unsignedInteger('watched_seconds')->default(0);
    $table->timestamp('completed_at')->nullable();

    $table->timestamps();

    $table->unique(['lesson_id', 'user_id']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_lesson_progress');
    }
};
