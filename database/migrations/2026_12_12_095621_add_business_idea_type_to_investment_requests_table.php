<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('investment_requests', function (Blueprint $table) {
            $table->string('business_idea_type', 20)
                ->nullable()
                ->after('business_stage');
        });
    }

    public function down(): void
    {
        Schema::table('investment_requests', function (Blueprint $table) {
            $table->dropColumn('business_idea_type');
        });
    }
};