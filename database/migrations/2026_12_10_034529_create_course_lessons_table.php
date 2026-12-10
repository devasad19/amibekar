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

Schema::create('course_lessons', function (Blueprint $table) {
    $table->id();

    $table->foreignId('section_id')
        ->constrained('course_sections')
        ->cascadeOnDelete();

    $table->string('title');
    $table->string('content_type')->default('article');

    $table->text('video_url')->nullable();
    $table->longText('content')->nullable();
    $table->string('file_path')->nullable();

    $table->unsignedInteger('duration_minutes')->default(0);
    $table->boolean('is_preview')->default(false);

    $table->unsignedInteger('sort_order')->default(0);

    $table->timestamps();

    $table->index(['section_id', 'sort_order']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_lessons');
    }
};
