
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // উদ্যোক্তা / মালিক
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // বিদ্যমান Category Table
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->string('name', 180);
            $table->string('slug')->unique();

            // product অথবা service
            $table->string('item_type', 20)->default('product');

            $table->string('sku', 80)->nullable();

            $table->string('short_description', 500)->nullable();
            $table->longText('description')->nullable();

            // মূল্য
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('compare_at_price', 12, 2)->nullable();

            // fixed, starting_from, negotiable, free
            $table->string('pricing_type', 30)->default('fixed');

            $table->string('unit_label', 50)->nullable();

            // Stock
            $table->boolean('track_inventory')->default(false);
            $table->decimal('stock_quantity', 12, 3)->nullable();

            // draft, published, paused
            $table->string('status', 20)->default('draft');

            // প্রধান ছবি
            $table->string('image')->nullable();

            $table->timestamp('published_at')->nullable();

            $table->unsignedInteger('views')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'item_type', 'status']);
            $table->index(['category_id', 'status']);
            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
