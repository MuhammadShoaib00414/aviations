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
            $table->unsignedBigInteger('airport_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_airline_slas', function (Blueprint $table) {
            $table->unsignedBigInteger('airport_id')->nullable(false)->change();
        });
    }
};
