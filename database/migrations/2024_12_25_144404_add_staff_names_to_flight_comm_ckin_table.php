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
            $table->string('ckin_staff_names')->nullable()->after('ckin_staff');
            $table->string('gate_staff_names')->nullable()->after('gate_staff');
            $table->string('spvr_names')->nullable()->after('spvr');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_comm_ckin', function (Blueprint $table) {
            $table->dropColumn('ckin_staff_names');
            $table->dropColumn('gate_staff_names');
            $table->dropColumn('spvr_names');
        });
    }
};
