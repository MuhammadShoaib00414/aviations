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
        Schema::table('aircraft_type_master', function (Blueprint $table) {
            //
            $table->string('body_type')->nullable()->after('icao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft_type_master', function (Blueprint $table) {
            //
            $table->dropColumn('body_type');
        });
    }
};
