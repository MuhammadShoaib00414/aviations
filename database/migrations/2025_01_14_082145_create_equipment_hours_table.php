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
        Schema::create('equipment_hours', function (Blueprint $table) {
            $table->id();
            $table->integer('equipment_id');
            $table->string('location');
            $table->string('operating_hours');
            $table->string('mileage');
            $table->string('fuel_consumption');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment_hours');
    }
};
