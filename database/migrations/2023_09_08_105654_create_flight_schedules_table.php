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
        Schema::create('flight_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id')->nullable();
            $table->unsignedBigInteger('aircraft_id')->nullable();
            $table->unsignedBigInteger('flight_number_id')->nullable();
            $table->dateTime('flight_datetime')->nullable();
            $table->unsignedBigInteger('departure_airport_id')->nullable();
            $table->unsignedBigInteger('arrival_airport_id')->nullable();
            $table->time('scheduled_departure_time')->nullable();
            $table->time('scheduled_arrival_time')->nullable();
            $table->string('status')->nullable();
            $table->string('gate')->nullable();
            $table->text('remarks')->nullable();
            $table->json('additional_info')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_schedules');
    }
};
