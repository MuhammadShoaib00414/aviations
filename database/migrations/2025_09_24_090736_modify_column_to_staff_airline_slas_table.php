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
        Schema::table('staff_airline_slas', function (Blueprint $table) {
            $table->integer('priority_level')->nullable()->after('airport_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_airline_slas', function (Blueprint $table) {
            $table->dropColumn('priority_level');
        });
    }
};
