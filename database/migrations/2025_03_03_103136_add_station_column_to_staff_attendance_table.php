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
        Schema::table('staff_attendance', function (Blueprint $table) {
            //
            $table->integer('station_id')->nullable()->after('employee_id');
            $table->string('reason')->nullable()->after('status');
            $table->string('remarks')->nullable()->after('reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_attendance', function (Blueprint $table) {
            //
            $table->dropColumn('station_id');
            $table->dropColumn('reason');
            $table->dropColumn('remarks');
        });
    }
};
