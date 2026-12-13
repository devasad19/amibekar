<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('investment_proposals', function (Blueprint $table) {
            $table->unique(
                [
                    'investment_request_id',
                    'sender_user_id',
                    'proposal_type',
                ],
                'unique_investor_request_proposal'
            );
        });
    }

    public function down(): void
    {
        Schema::table('investment_proposals', function (Blueprint $table) {
            $table->dropUnique('unique_investor_request_proposal');
        });
    }
};