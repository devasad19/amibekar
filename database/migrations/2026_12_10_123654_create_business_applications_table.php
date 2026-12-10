
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_post_id')
                ->constrained('business_posts')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->text('message')->nullable();

            $table->decimal('offered_investment', 14, 2)->nullable();

            $table->string('status', 20)->default('pending');
            // pending / reviewed / shortlisted / accepted / rejected

            $table->timestamp('applied_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['business_post_id', 'user_id'],
                'business_application_unique'
            );

            $table->index(['user_id', 'status']);
            $table->index(['business_post_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_applications');
    }
};
