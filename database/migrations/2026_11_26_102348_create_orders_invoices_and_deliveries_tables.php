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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('contract_id')->constrained();
            $table->foreignId('customer_id')->constrained();
            $table->enum('status', ['wacht_op_betaling', 'vrijgegeven', 'in_behandeling', 'afgerond'])->default('wacht_op_betaling');
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('contract_id')->constrained();
            $table->foreignId('order_id')->nullable()->constrained();
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->decimal('amount_excl_vat', 10, 2);
            $table->decimal('vat_percentage', 5, 2)->default(21);
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', ['onbetaald', 'betaald', 'achterstallig'])->default('onbetaald');
            $table->dateTime('sent_at')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->foreignId('paid_marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('last_reminder_sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained();
            $table->boolean('customer_confirmed')->default(false);
            $table->dateTime('customer_confirmed_at')->nullable();
            $table->enum('status', ['wacht_op_bevestiging', 'klaar_voor_planning', 'gepland', 'geleverd'])->default('wacht_op_bevestiging');
            $table->dateTime('scheduled_date')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->string('signed_by_customer')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('orders');
    }
};
