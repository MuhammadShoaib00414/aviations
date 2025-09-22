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
            $table->boolean('is_break')->default(false)->after('branch_id');
            $table->boolean('is_training')->default(false)->after('is_break');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roster_service_employee', function (Blueprint $table) {
            $table->dropColumn('is_break');
            $table->dropColumn('is_training');
        });
    }
};
