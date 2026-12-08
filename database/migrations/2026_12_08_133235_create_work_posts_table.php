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
        Schema::create('work_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('posted_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('organization_id')
                ->nullable()
                ->constrained('organizations')
                ->nullOnDelete();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->foreignId('location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->longText('description');

            $table->string('work_type')->nullable();
            $table->string('payment_type')->default('negotiable');

            $table->decimal('payment_amount', 12, 2)->nullable();

            $table->unsignedInteger('workers_needed')->default(1);

            $table->date('work_date')->nullable();
            $table->date('application_deadline')->nullable();

            $table->string('contact_phone', 20)->nullable();

            $table->string('status')->default('draft');

            $table->unsignedInteger('views')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'work_date']);
            $table->index(['category_id', 'location_id']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_posts');
    }
};
