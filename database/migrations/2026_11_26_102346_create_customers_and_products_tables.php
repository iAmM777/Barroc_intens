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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone');
            $table->string('kvk_number')->nullable();
            $table->string('vat_number')->nullable();
            $table->string('billing_street');
            $table->string('billing_postal_code');
            $table->string('billing_city');
            $table->string('delivery_street');
            $table->string('delivery_postal_code');
            $table->string('delivery_city');
            $table->enum('payment_method', ['factuur', 'automatische_incasso']);
            $table->enum('status', ['prospect', 'actief', 'opgezegd'])->default('prospect');
            $table->enum('bkr_status', ['niet_gecontroleerd', 'goedgekeurd', 'negatief'])->default('niet_gecontroleerd');
            $table->dateTime('bkr_checked_at')->nullable();
            $table->foreignId('bkr_checked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('customer_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->text('note');
            $table->dateTime('appointment_date')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('article_number')->unique();
            $table->string('name');
            $table->enum('category', ['machine', 'koffiebonen', 'onderdeel']);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('installation_cost', 10, 2)->default(0);
            $table->boolean('has_grinder')->nullable();
            $table->enum('grind_type', ['bonen', 'snelfilter', 'espresso', 'nvt'])->default('nvt');
            $table->string('supplier')->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->integer('min_stock_quantity')->default(3);
            $table->dateTime('last_ordered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('customer_notes');
        Schema::dropIfExists('customers');
    }
};
