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
        Schema::table('airlines_settings', function (Blueprint $table) {
            $table->string('weight')->nullable()->after('airline_operations_type');
            $table->string('distance')->nullable()->after('weight');
            $table->string('pressure')->nullable()->after('distance');
            $table->string('capacity')->nullable()->after('pressure');
            $table->string('mass')->nullable()->after('capacity');
            $table->string('length')->nullable()->after('mass');
            $table->string('time')->nullable()->after('length');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('airlines_settings', function (Blueprint $table) {
            //
        });
    }
};
