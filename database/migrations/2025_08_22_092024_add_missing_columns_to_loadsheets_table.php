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
        Schema::table('loadsheets', function (Blueprint $table) {
            // Add missing weight columns only if they don't exist
            if (!Schema::hasColumn('loadsheets', 'zero_fuel_weight_actual')) {
                $table->integer('zero_fuel_weight_actual')->nullable()->after('landing_togw');
            }
            if (!Schema::hasColumn('loadsheets', 'zero_fuel_weight_max')) {
                $table->integer('zero_fuel_weight_max')->nullable()->after('zero_fuel_weight_actual');
            }
            if (!Schema::hasColumn('loadsheets', 'take_off_weight_actual')) {
                $table->integer('take_off_weight_actual')->nullable()->after('zero_fuel_weight_max');
            }
            if (!Schema::hasColumn('loadsheets', 'take_off_weight_max')) {
                $table->integer('take_off_weight_max')->nullable()->after('take_off_weight_actual');
            }
            if (!Schema::hasColumn('loadsheets', 'landing_weight_actual')) {
                $table->integer('landing_weight_actual')->nullable()->after('take_off_weight_max');
            }
            if (!Schema::hasColumn('loadsheets', 'landing_weight_max')) {
                $table->integer('landing_weight_max')->nullable()->after('landing_weight_actual');
            }
            
            // Add missing compartment column only if it doesn't exist
            if (!Schema::hasColumn('loadsheets', 'compartment_0')) {
                $table->integer('compartment_0')->nullable()->after('compartment_5');
            }
            
            // Add approved_by column if it doesn't exist
            if (!Schema::hasColumn('loadsheets', 'approved_by')) {
                $table->string('approved_by')->nullable()->after('checked_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loadsheets', function (Blueprint $table) {
            $columnsToDrop = [];
            
            if (Schema::hasColumn('loadsheets', 'zero_fuel_weight_actual')) {
                $columnsToDrop[] = 'zero_fuel_weight_actual';
            }
            if (Schema::hasColumn('loadsheets', 'zero_fuel_weight_max')) {
                $columnsToDrop[] = 'zero_fuel_weight_max';
            }
            if (Schema::hasColumn('loadsheets', 'take_off_weight_actual')) {
                $columnsToDrop[] = 'take_off_weight_actual';
            }
            if (Schema::hasColumn('loadsheets', 'take_off_weight_max')) {
                $columnsToDrop[] = 'take_off_weight_max';
            }
            if (Schema::hasColumn('loadsheets', 'landing_weight_actual')) {
                $columnsToDrop[] = 'landing_weight_actual';
            }
            if (Schema::hasColumn('loadsheets', 'landing_weight_max')) {
                $columnsToDrop[] = 'landing_weight_max';
            }
            if (Schema::hasColumn('loadsheets', 'compartment_0')) {
                $columnsToDrop[] = 'compartment_0';
            }
            if (Schema::hasColumn('loadsheets', 'approved_by')) {
                $columnsToDrop[] = 'approved_by';
            }
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
