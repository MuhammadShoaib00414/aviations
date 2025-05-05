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
        Schema::table('staff_breaks', function (Blueprint $table) {
            $table->dropForeign(['roster_service_employee_id']);
        });

        Schema::table('staff_breaks', function (Blueprint $table) {
            $table->unsignedBigInteger('roster_service_employee_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_breaks', function (Blueprint $table) {
            //
        });
    }
};
