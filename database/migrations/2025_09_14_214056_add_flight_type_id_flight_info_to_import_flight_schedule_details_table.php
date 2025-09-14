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
        Schema::table('import_flight_schedule_details', function (Blueprint $table) {
            $table->string('flight_info')->nullable()->after('flight_number_id');
            $table->unsignedBigInteger('flight_type_id')->nullable()->after('flight_info');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('import_flight_schedule_details', function (Blueprint $table) {
            $table->dropColumn('flight_info');
            $table->dropColumn('flight_type_id');
        });
    }
};
