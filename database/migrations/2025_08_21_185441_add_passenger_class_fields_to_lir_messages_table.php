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
        Schema::table('lir_messages', function (Blueprint $table) {
            $table->integer('business_class')->default(0)->after('baggage'); // J
            $table->integer('premium_economy')->default(0)->after('business_class'); // W  
            $table->integer('economy_class')->default(0)->after('premium_economy'); // Y
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lir_messages', function (Blueprint $table) {
            $table->dropColumn(['business_class', 'premium_economy', 'economy_class']);
        });
    }
};