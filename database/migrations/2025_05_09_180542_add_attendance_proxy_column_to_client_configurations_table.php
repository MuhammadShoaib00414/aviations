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
        Schema::table('client_configurations', function (Blueprint $table) {
            //
            $table->string('attendance_proxy')->nullable()->after('leave_type');
            $table->string('location_required')->nullable()->after('attendance_proxy');
            $table->string('ip_require')->nullable()->after('location_required');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('client_configurations', function (Blueprint $table) {
            //
            $table->dropColumn('attendance_proxy');
            $table->dropColumn('location_required');
            $table->dropColumn('ip_require');
        });
    }
};
