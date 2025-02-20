<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add temporary DATE columns only if they don't already exist
        Schema::table('roster_service_employee', function (Blueprint $table) {
            if (!Schema::hasColumn('roster_service_employee', 'temp_date')) {
                $table->date('temp_date')->nullable();
            }
            if (!Schema::hasColumn('roster_service_employee', 'temp_time_in')) {
                $table->date('temp_time_in')->nullable();
            }
            if (!Schema::hasColumn('roster_service_employee', 'temp_time_out')) {
                $table->date('temp_time_out')->nullable();
            }
            if (!Schema::hasColumn('roster_service_employee', 'temp_actual_time_in')) {
                $table->date('temp_actual_time_in')->nullable();
            }
            if (!Schema::hasColumn('roster_service_employee', 'temp_actual_time_out')) {
                $table->date('temp_actual_time_out')->nullable();
            }
        });

        // 2. Drop old VARCHAR columns
        Schema::table('roster_service_employee', function (Blueprint $table) {
            if (Schema::hasColumn('roster_service_employee', 'date')) {
                $table->dropColumn('date');
            }
            if (Schema::hasColumn('roster_service_employee', 'time_in')) {
                $table->dropColumn('time_in');
            }
            if (Schema::hasColumn('roster_service_employee', 'time_out')) {
                $table->dropColumn('time_out');
            }
            if (Schema::hasColumn('roster_service_employee', 'actual_time_in')) {
                $table->dropColumn('actual_time_in');
            }
            if (Schema::hasColumn('roster_service_employee', 'actual_time_out')) {
                $table->dropColumn('actual_time_out');
            }
        });

        // 3. Rename temporary DATE columns to original column names
        Schema::table('roster_service_employee', function (Blueprint $table) {
            $table->renameColumn('temp_date', 'date');
            $table->renameColumn('temp_time_in', 'time_in');
            $table->renameColumn('temp_time_out', 'time_out');
            $table->renameColumn('temp_actual_time_in', 'actual_time_in');
            $table->renameColumn('temp_actual_time_out', 'actual_time_out');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Revert: Add temporary VARCHAR columns
        Schema::table('roster_service_employee', function (Blueprint $table) {
            if (!Schema::hasColumn('roster_service_employee', 'temp_date')) {
                $table->string('temp_date')->nullable();
            }
            if (!Schema::hasColumn('roster_service_employee', 'temp_time_in')) {
                $table->string('temp_time_in')->nullable();
            }
            if (!Schema::hasColumn('roster_service_employee', 'temp_time_out')) {
                $table->string('temp_time_out')->nullable();
            }
            if (!Schema::hasColumn('roster_service_employee', 'temp_actual_time_in')) {
                $table->string('temp_actual_time_in')->nullable();
            }
            if (!Schema::hasColumn('roster_service_employee', 'temp_actual_time_out')) {
                $table->string('temp_actual_time_out')->nullable();
            }
        });

        // 2. Drop DATE columns
        Schema::table('roster_service_employee', function (Blueprint $table) {
            if (Schema::hasColumn('roster_service_employee', 'date')) {
                $table->dropColumn('date');
            }
            if (Schema::hasColumn('roster_service_employee', 'time_in')) {
                $table->dropColumn('time_in');
            }
            if (Schema::hasColumn('roster_service_employee', 'time_out')) {
                $table->dropColumn('time_out');
            }
            if (Schema::hasColumn('roster_service_employee', 'actual_time_in')) {
                $table->dropColumn('actual_time_in');
            }
            if (Schema::hasColumn('roster_service_employee', 'actual_time_out')) {
                $table->dropColumn('actual_time_out');
            }
        });

        // 3. Rename temp VARCHAR columns back to original column names
        Schema::table('roster_service_employee', function (Blueprint $table) {
            $table->renameColumn('temp_date', 'date');
            $table->renameColumn('temp_time_in', 'time_in');
            $table->renameColumn('temp_time_out', 'time_out');
            $table->renameColumn('temp_actual_time_in', 'actual_time_in');
            $table->renameColumn('temp_actual_time_out', 'actual_time_out');
        });
    }
};
