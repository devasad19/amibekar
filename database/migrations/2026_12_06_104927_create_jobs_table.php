<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organization_id')
                ->constrained('organizations')
                ->cascadeOnDelete();

            $table->foreignId('posted_by')
                ->constrained('users')
                ->cascadeOnDelete();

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

            $table->json('requirements')->nullable();
            $table->json('benefits')->nullable();

            $table->string('employment_type');
            $table->string('workplace_type')->default('onsite');

            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->string('salary_period')->nullable();
            $table->boolean('salary_negotiable')->default(false);

            $table->unsignedInteger('vacancies')->default(1);
            $table->date('application_deadline')->nullable();

            $table->string('status')->default('draft');
            $table->unsignedInteger('views')->default(0);

            // Employer-specific fields
            $table->string('education_level')->nullable();
            $table->unsignedTinyInteger('experience_min_years')->nullable();
            $table->unsignedTinyInteger('experience_max_years')->nullable();

            $table->unsignedTinyInteger('age_min')->nullable();
            $table->unsignedTinyInteger('age_max')->nullable();

            $table->string('gender_preference')->default('any');

            $table->string('application_method')->default('platform');
            $table->string('application_email')->nullable();
            $table->text('application_url')->nullable();
            $table->text('application_instructions')->nullable();

            $table->string('contact_person')->nullable();
            $table->string('contact_phone', 30)->nullable();

            $table->timestamp('published_at')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('rejection_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['organization_id', 'status']);
            $table->index(['category_id', 'location_id']);
            $table->index(['application_deadline']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};