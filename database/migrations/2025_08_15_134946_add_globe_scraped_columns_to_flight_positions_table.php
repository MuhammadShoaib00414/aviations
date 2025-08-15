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
            $table->string('globe_groundspeed')->nullable()->after('id');
            $table->string('globe_baro_altitude')->nullable()->after('globe_groundspeed');
            $table->string('globe_wgs84_altitude')->nullable()->after('globe_baro_altitude');
            $table->string('globe_vert_rate')->nullable()->after('globe_wgs84_altitude');
            $table->string('globe_track')->nullable()->after('globe_vert_rate');
            $table->string('globe_position')->nullable()->after('globe_track');
            $table->string('globe_distance')->nullable()->after('globe_position');
            $table->timestamp('globe_scraped_at')->nullable()->after('globe_distance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_positions', function (Blueprint $table) {
            $table->dropColumn([
                'globe_groundspeed',
                'globe_baro_altitude', 
                'globe_wgs84_altitude',
                'globe_vert_rate',
                'globe_track',
                'globe_position',
                'globe_distance',
                'globe_scraped_at'
            ]);
        });
    }
};
