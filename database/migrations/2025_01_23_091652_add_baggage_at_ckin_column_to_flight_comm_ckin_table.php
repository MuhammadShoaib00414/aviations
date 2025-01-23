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
            $table->integer('baggage_ckin_pcs')->nullable()->after('spvr_remark');
            $table->integer('baggage_ckin_wt')->nullable()->after('baggage_ckin_pcs');
            $table->integer('baggage_gate_pcs')->nullable()->after('baggage_ckin_wt');
            $table->integer('baggage_gate_wt')->nullable()->after('baggage_gate_pcs');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight_comm_ckin', function (Blueprint $table) {
            //
            $table->dropColumn('baggage_ckin_pcs');
            $table->dropColumn('baggage_ckin_wt');
            $table->dropColumn('baggage_gate_pcs');
            $table->dropColumn('baggage_gate_wt');
        });
    }
};
