
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_interviews', function (Blueprint $table) {

            $table->id();

            $table->foreignId('job_application_id')
                ->constrained('job_applications')
                ->cascadeOnDelete();

            $table->foreignId('scheduled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('interview_type')
                ->default('offline');

            $table->dateTime('scheduled_at');

            $table->unsignedSmallInteger('duration_minutes')
                ->nullable();

            $table->string('location')->nullable();

            $table->string('meeting_url')->nullable();

            $table->text('instructions')->nullable();

            $table->string('status')->default('scheduled');

            $table->text('feedback')->nullable();

            $table->timestamps();

            $table->index([
                'job_application_id',
                'scheduled_at'
            ]);

            $table->index('status');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_interviews');
    }
};
