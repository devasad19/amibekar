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
Schema::create('investment_proposals', function (Blueprint $table) {
    $table->id();

    // Investor-এর প্রকাশিত অফারের বিপরীতে আবেদন
    $table->foreignId('investment_offer_id')
        ->nullable()
        ->constrained('investment_offers')
        ->cascadeOnDelete();

    // Seeking Investment-এর আবেদনের বিপরীতে Investor-এর অফার
    $table->foreignId('investment_request_id')
        ->nullable()
        ->constrained('investment_requests')
        ->cascadeOnDelete();

    $table->foreignId('sender_user_id')
        ->constrained('users')
        ->cascadeOnDelete();

    $table->foreignId('receiver_user_id')
        ->constrained('users')
        ->cascadeOnDelete();

    $table->string('proposal_type', 30);
    // application, investment_offer

    $table->decimal('proposed_amount', 14, 2)->nullable();

    $table->decimal('equity_percentage', 5, 2)->nullable();

    $table->decimal('profit_share_percentage', 5, 2)->nullable();

    $table->text('message');

    $table->string('status', 20)->default('pending');
    // pending, reviewed, shortlisted, accepted, rejected, withdrawn

    $table->timestamp('reviewed_at')->nullable();
    $table->timestamp('responded_at')->nullable();

    $table->timestamps();

    $table->index(['sender_user_id', 'status']);
    $table->index(['receiver_user_id', 'status']);
    $table->index(['investment_offer_id', 'status']);
    $table->index(['investment_request_id', 'status']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investment_proposals');
    }


};
