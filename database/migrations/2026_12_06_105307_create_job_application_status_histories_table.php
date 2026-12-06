
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_application_status_histories', function (Blueprint $table) {

            $table->id();

            $table->foreignId('job_application_id')
                ->constrained('job_applications')
                ->cascadeOnDelete();

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('old_status')->nullable();

            $table->string('new_status');

            $table->text('note')->nullable();

            $table->timestamps();

            $table->index([
                'job_application_id',
                'created_at'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_application_status_histories');
    }
};
