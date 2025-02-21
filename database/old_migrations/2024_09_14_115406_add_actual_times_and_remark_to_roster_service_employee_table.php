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
            $table->timestamp('actual_time_in')->nullable()->after('time_in');
            $table->timestamp('actual_time_out')->nullable()->after('time_out');
            $table->string('remark')->nullable()->after('actual_time_out');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roster_service_employee', function (Blueprint $table) {
            //
            $table->dropColumn(['actual_time_in', 'actual_time_out', 'remark']);
        });
    }
};
