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
        Schema::table('clinic_settings', function (Blueprint $table) {
            $table->string('theme', 40)->default('sage_ivory')->after('invoice_footer_note');
            $table->string('footer_left_text')->nullable()->after('theme');
            $table->string('footer_right_text')->nullable()->after('footer_left_text');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clinic_settings', function (Blueprint $table) {
            $table->dropColumn(['theme', 'footer_left_text', 'footer_right_text']);
        });
    }
};
