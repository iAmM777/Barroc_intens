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
        Schema::create('maintenance_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('product_id')->nullable()->constrained();
            $table->foreignId('reported_by')->constrained('users');
            $table->string('error_code')->nullable();
            $table->text('description');
            $table->enum('status', ['open', 'ingepland', 'opgelost'])->default('open');
            $table->dateTime('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('maintenance_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('ticket_id')->nullable()->constrained('maintenance_tickets');
            $table->foreignId('delivery_id')->nullable()->constrained();
            $table->foreignId('technician_id')->constrained('users');
            $table->foreignId('planner_id')->constrained('users');
            $table->enum('appointment_type', ['levering_installatie', 'periodieke_keuring', 'storing']);
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->enum('status', ['gepland', 'afgerond', 'geannuleerd'])->default('gepland');
            $table->timestamps();
        });

        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->unique()->constrained('maintenance_appointments');
            $table->foreignId('technician_id')->constrained('users');
            $table->text('work_performed');
            $table->boolean('inspection_passed')->nullable();
            $table->string('customer_signature')->nullable();
            $table->dateTime('completed_at');
        });

        Schema::create('work_order_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->integer('quantity_used');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_order_parts');
        Schema::dropIfExists('work_orders');
        Schema::dropIfExists('maintenance_appointments');
        Schema::dropIfExists('maintenance_tickets');
    }
};
