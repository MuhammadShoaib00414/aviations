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
        Schema::table('roster_service_employee', function (Blueprint $table) {
            //
            $table->bigInteger('flight_id')->nullable()->after('airline_id');
            $table->bigInteger('airport_id')->nullable()->after('flight_id');
            $table->bigInteger('department_id')->nullable()->after('airport_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roster_service_employee', function (Blueprint $table) {
            //
            $table->dropColumn(['flight_id','airport_id','department_id']);
        });
    }
};
