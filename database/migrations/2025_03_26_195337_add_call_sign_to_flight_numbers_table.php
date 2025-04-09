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
            if (!Schema::hasColumn('flight_numbers', 'call_sign')) {
                $table->string('call_sign')->after('bound')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_numbers', function (Blueprint $table) {
            $table->dropColumn('call_sign');
        });
    }
};
