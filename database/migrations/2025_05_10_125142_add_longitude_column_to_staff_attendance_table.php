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
        Schema::table('staff_attendance', function (Blueprint $table) {
            //
            $table->string('longitude')->nullable()->after('remarks');
            $table->string('latitude')->nullable()->after('longitude');
            $table->string('regionName')->nullable()->after('latitude');
            $table->string('cityName')->nullable()->after('regionName');
            $table->string('zipCode')->nullable()->after('cityName');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_attendance', function (Blueprint $table) {
            //
            $table->dropColumn('longitude');
            $table->dropColumn('latitude');
            $table->dropColumn('regionName');
            $table->dropColumn('cityName');
            $table->dropColumn('zipCode');
        });
    }
};
