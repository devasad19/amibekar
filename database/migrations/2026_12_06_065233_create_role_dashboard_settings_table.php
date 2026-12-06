
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_dashboard_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('role_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('welcome_text')->nullable();

            $table->json('widgets')->nullable();
            $table->json('design_settings')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_dashboard_settings');
    }
};
