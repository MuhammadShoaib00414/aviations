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
            $table->string('used_proxy')->nullable()->after('zipCode');
            $table->string('time_out_ip')->nullable()->after('used_proxy');
            $table->string('time_out_device')->nullable()->after('time_out_ip');
            $table->string('time_out_latitude')->nullable()->after('time_out_device');
            $table->string('time_out_longitude')->nullable()->after('time_out_latitude');
            $table->string('time_out_regionName')->nullable()->after('time_out_longitude');
            $table->string('time_out_cityName')->nullable()->after('time_out_regionName');
            $table->string('time_out_used_proxy')->nullable()->after('time_out_cityName');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_attendance', function (Blueprint $table) {
            //
            $table->dropColumn('used_proxy');
            $table->dropColumn('time_out_ip');
            $table->dropColumn('time_out_device');
            $table->dropColumn('time_out_latitude');
            $table->dropColumn('time_out_longitude');
            $table->dropColumn('time_out_regionName');
            $table->dropColumn('time_out_cityName');
            $table->dropColumn('time_out_used_proxy');


        });
    }
};
