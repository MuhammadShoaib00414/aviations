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
            // $table->boolean('is_initial_grace')->default(false)->after('shift_id');
            // $table->boolean('is_end_grace')->default(false)->after('is_initial_grace');
            $table->dropColumn(['is_initial_grace', 'is_end_grace']);
       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roster_service_employee', function (Blueprint $table) {
            $table->dropColumn(['is_initial_grace', 'is_end_grace']);
        });
    }
};
