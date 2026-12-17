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
        Schema::create('clinic_settings', function (Blueprint $table) {
            $table->id();
            $table->string('clinic_name')->default('PhysioCare');
            $table->string('clinic_tagline')->default('Rehab & Home EMR');
            $table->text('clinic_description')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('currency_symbol', 10)->default('₹');
            $table->decimal('default_session_fee', 10, 2)->default(600.00);
            $table->decimal('default_home_visit_charge', 10, 2)->default(250.00);
            $table->integer('default_slot_duration_minutes')->default(45);
            $table->decimal('default_tax_percentage', 5, 2)->default(0.00);
            $table->string('invoice_prefix', 20)->default('INV');
            $table->text('invoice_footer_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinic_settings');
    }
};
