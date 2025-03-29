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
        Schema::table('flight_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('flight_schedules', 'airline_id')) {
               $table->unsignedInteger('airline_id')->after('aircraft_id')->nullable();
            }
            if(!Schema::hasColumn('flight_schedules', 'fs_status')){
                $table->enum('fs_status', ['active', 'inactive'])->default('active')->after('additional_info');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_schedules', function (Blueprint $table) {
            //
        });
    }
};
