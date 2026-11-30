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
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->text('intake_notes')->nullable();
            $table->enum('payment_interval', ['maandelijks', 'driemaandelijks'])->default('maandelijks');
            $table->enum('status', ['openstaand', 'verzonden', 'ondertekend', 'afgewezen'])->default('openstaand');
            $table->dateTime('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('installation_cost', 10, 2)->default(0);
        });

        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number')->unique();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('quote_id')->nullable()->constrained();
            $table->foreignId('previous_contract_id')->nullable()->constrained('contracts');
            $table->enum('payment_interval', ['maandelijks', 'driemaandelijks'])->default('maandelijks');
            $table->unsignedTinyInteger('notice_period_months')->default(2);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['concept', 'verzonden', 'ondertekend', 'beeindigd'])->default('concept');
            $table->string('signed_by_name')->nullable();
            $table->dateTime('signed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contract_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->integer('quantity');
            $table->decimal('monthly_price', 10, 2);
            $table->decimal('installation_cost', 10, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_items');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('quote_items');
        Schema::dropIfExists('quotes');
    }
};
