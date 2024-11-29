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
            $table->tinyInteger('is_valid')->after('distance')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_numbers', function (Blueprint $table) {
            $table->dropColumn('is_valid');
        });
    }
};
