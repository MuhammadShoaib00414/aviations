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
        Schema::table('equipments', function (Blueprint $table) {
            //
            $table->date('last_maintenance_date')->nullable()->after('equipment_status');
            $table->string('maintenance_schedule')->nullable()->after('last_maintenance_date');
            $table->string('condition')->nullable()->after('maintenance_schedule');
            $table->string('tracking_number')->nullable()->after('condition');
            $table->string('status')->nullable()->after('tracking_number');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipments', function (Blueprint $table) {
            //
            $table->dropColumn('last_maintenance_date');
            $table->dropColumn('maintenance_schedule');
            $table->dropColumn('condition');
            $table->dropColumn('tracking_number');
            $table->dropColumn('status');
        });
    }
};
