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
            $table->datetime('time_in')->nullable()->change();
            $table->datetime('time_out')->nullable()->change();
            $table->datetime('actual_time_in')->nullable()->change();
            $table->datetime('actual_time_out')->nullable()->change();
            $table->datetime('time_in_date')->nullable()->change();
            $table->datetime('time_out_date')->nullable()->change();
            $table->datetime('sla_time_in')->nullable()->change();
            $table->datetime('sla_time_out')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roster_service_employee', function (Blueprint $table) {
            $table->string('date')->change();
            $table->string('time_in')->change();
            $table->string('time_out')->change();
            $table->string('actual_time_in')->change();
            $table->string('actual_time_out')->change();
            $table->string('time_in_date')->change();
            $table->string('time_out_date')->change();
            $table->string('sla_time_in')->change();
            $table->string('sla_time_out')->change();
        });
    }
};
