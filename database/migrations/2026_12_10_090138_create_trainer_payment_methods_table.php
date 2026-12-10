
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainer_payment_methods', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('method', 20); // bkash, nagad, rocket

            $table->string('account_number', 30);

            $table->string('account_type', 20)
                ->default('personal'); // personal, merchant

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['user_id', 'method'],
                'trainer_payment_method_unique'
            );

            $table->index(['method', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainer_payment_methods');
    }
};
