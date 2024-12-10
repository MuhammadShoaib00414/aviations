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
        Schema::table('flight_numbers', function (Blueprint $table) {
            $table->dateTime('std')->after('arrival_airport_id')->nullable();
            $table->dateTime('sta')->after('std')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_numbers', function (Blueprint $table) {
            $table->dropColumn('std');
            $table->dropColumn('sta');
        });
    }
};
