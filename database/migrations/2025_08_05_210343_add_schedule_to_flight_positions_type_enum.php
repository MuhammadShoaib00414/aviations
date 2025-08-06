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
        Schema::table('flight_positions', function (Blueprint $table) {
            $table->enum('type', ['live', 'scheduled', 'historical', 'schedule'])->default('live')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_positions', function (Blueprint $table) {
            $table->enum('type', ['live', 'scheduled', 'historical'])->default('live')->change();
        });
    }
};
