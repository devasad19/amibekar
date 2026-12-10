
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('post_type', 30)->default('opportunity');
            // opportunity / partnership

            $table->string('title', 200);
            $table->string('slug')->unique();

            $table->string('short_description', 500)->nullable();
            $table->longText('description');

            $table->string('location')->nullable();

            $table->decimal('investment_min', 14, 2)->nullable();
            $table->decimal('investment_max', 14, 2)->nullable();

            $table->boolean('investment_required')->default(false);

            $table->date('application_deadline')->nullable();

            $table->string('status', 20)->default('draft');
            // draft / published / paused / closed

            $table->unsignedInteger('views')->default(0);

            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['post_type', 'status']);
            $table->index(['category_id', 'status']);
            $table->index(['user_id', 'post_type', 'status']);
            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_posts');
    }
};
