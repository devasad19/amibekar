
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {

            // Qualification
            $table->string('education_level')->nullable();

            $table->unsignedTinyInteger('experience_min_years')
                ->nullable();

            $table->unsignedTinyInteger('experience_max_years')
                ->nullable();

            // Age and Gender
            $table->unsignedTinyInteger('age_min')->nullable();
            $table->unsignedTinyInteger('age_max')->nullable();

            $table->string('gender_preference')
                ->nullable();

            // Application Method
            $table->string('application_method')
                ->default('platform');

            $table->string('application_email')
                ->nullable();

            $table->string('application_url')
                ->nullable();

            $table->text('application_instructions')
                ->nullable();

            // Contact Information
            $table->string('contact_person')->nullable();

            $table->string('contact_phone', 20)
                ->nullable();

            // Admin Approval
            $table->timestamp('published_at')->nullable();

            $table->timestamp('approved_at')->nullable();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('rejection_reason')->nullable();

            // Indexes
            $table->index('education_level');
            $table->index('gender_preference');
            $table->index('application_method');

        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {

            $table->dropForeign(['approved_by']);

            $table->dropIndex(['education_level']);
            $table->dropIndex(['gender_preference']);
            $table->dropIndex(['application_method']);

            $table->dropColumn([
                'education_level',
                'experience_min_years',
                'experience_max_years',
                'age_min',
                'age_max',
                'gender_preference',
                'application_method',
                'application_email',
                'application_url',
                'application_instructions',
                'contact_person',
                'contact_phone',
                'published_at',
                'approved_at',
                'approved_by',
                'rejection_reason',
            ]);

        });
    }
};
