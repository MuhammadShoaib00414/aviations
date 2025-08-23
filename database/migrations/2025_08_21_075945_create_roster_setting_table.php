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
        Schema::create('roster_setting', function (Blueprint $table) {
            $table->id();
            $table->integer('allowed_gap')->nullable();
            $table->integer('break_time')->nullable();
            $table->integer('minimum_duty_hours')->nullable();
            $table->integer('maximum_duty_hours')->nullable();
            $table->enum('allowed_overlapping',['yes','no'])->nullable();
            $table->integer('allowed_overlapping_minutes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roster_setting');
    }
};
