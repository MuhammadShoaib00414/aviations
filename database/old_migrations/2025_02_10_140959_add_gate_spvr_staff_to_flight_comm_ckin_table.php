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
        Schema::table('flight_comm_ckin', function (Blueprint $table) {
            //
            $table->string('gate_spvr_staff')->nullable()->after('gate_staff_names');
            $table->string('gate_spvr_staff_names')->nullable()->after('gate_spvr_staff');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_comm_ckin', function (Blueprint $table) {
            //
            $table->dropColumn('gate_spvr_staff');
            $table->dropColumn('gate_spvr_staff_names');
        });
    }
};
