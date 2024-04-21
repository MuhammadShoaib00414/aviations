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
        if (!Schema::hasColumn('airports', 'staff_locations')) {
            Schema::table('airports', function (Blueprint $table) {
                $table->enum('staff_locations', ['Active', 'Inactive'])->default('Inactive')->after('handling_airport');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('airports', function (Blueprint $table) {
            $table->dropColumn('staff_locations');
        });
    }
};
