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
        Schema::table('quotes', function (Blueprint $table) {
            $table->string('grind_type')->nullable();
            $table->decimal('one_time_total', 10, 2)->default(0);
            $table->decimal('monthly_total', 10, 2)->default(0);
            $table->json('pricing_snapshot')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->dropColumn(['grind_type', 'one_time_total', 'monthly_total', 'pricing_snapshot']);
        });
    }
};
