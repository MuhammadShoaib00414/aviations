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
            $table->dropColumn('reporting_time_variance');
            $table->enum('reporting_type', ['by_sla', 'all_slas', 'by_default'])->nullable()->after('flight_group');
            $table->renameColumn('start_of_duty_time', 'reporting_minutes');
            $table->text('reporting_slas')->nullable()->after('start_of_duty_time');
            $table->dropColumn('release_time_variance');
            $table->enum('release_type', ['by_sla', 'all_slas', 'by_default'])->nullable()->after('reporting_slas');
            $table->renameColumn('release_start_of_duty_time', 'release_minutes');
            $table->text('release_slas')->nullable()->after('release_start_of_duty_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roster_setting', function (Blueprint $table) {
            //
        });
    }
};
