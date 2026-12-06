
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('modules')
                ->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('description')->nullable();
            $table->string('icon')->nullable();

            // Fixed application route identifier, not a PHP class name
            $table->string('route_key')->nullable();

            // Editable page content and design configuration
            $table->json('page_content')->nullable();
            $table->json('design_settings')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['parent_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
