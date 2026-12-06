<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employer_saved_candidates', function (Blueprint $table) {

            $table->id();

            $table->foreignId('organization_id')
                ->constrained('organizations')
                ->cascadeOnDelete();

            $table->foreignId('candidate_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('saved_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('note')->nullable();

            $table->timestamps();

            $table->unique([
                'organization_id',
                'candidate_user_id'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employer_saved_candidates');
    }
};
