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
            if (!Schema::hasColumn('flight_numbers', 'flight_info')) {
                $table->string('flight_info')->after('flight_number')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_numbers', function (Blueprint $table) {
            $table->dropColumn('flight_info');
        });
    }
};


