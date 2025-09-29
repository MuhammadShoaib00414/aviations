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
        Schema::table('roster_setting', function (Blueprint $table) {
            $table->text('department_shifts')->nullable()->after('terminal_setting');
            $table->text('hidden_positions')->nullable()->after('department_shifts');
            $table->text('exempt_positions')->nullable()->after('hidden_positions');
            $table->dropColumn('mandatory_days_off');
            $table->dropColumn('auto_day_off_type');
            $table->dropColumn('alternative_days');
            $table->dropColumn('default_days');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roster_setting', function (Blueprint $table) {
            $table->text('mandatory_days_off')->nullable();
            $table->text('auto_day_off_type')->nullable();
            $table->text('alternative_days')->nullable();
            $table->text('default_days')->nullable();
            $table->dropColumn(['department_shifts', 'hidden_positions', 'exempt_positions']);
        });
    }
};
