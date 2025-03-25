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
        Schema::table('delay_code', function (Blueprint $table) {
            if (!Schema::hasColumn('flights', 'flight_delay_id')) {
                $table->bigInteger('flight_delay_id')->after('id')->nullable();
                $table->string('delay_type')->after('airline')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delay_code', function (Blueprint $table) {
            $table->dropColumn('flight_delay_id');
            $table->dropColumn('delay_type');
        });
    }
};
