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
        Schema::create('temp_flight_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('import_flight_schedule_detail_id')->index();
            $table->unsignedBigInteger('airline_id')->index();
            $table->unsignedBigInteger('flight_number_id')->index();
            $table->unsignedBigInteger('aircraft_type_id')->index()->nullable();
            $table->unsignedBigInteger('aircraft_id')->index()->nullable();
            $table->dateTime('flight_datetime')->nullable();
            $table->unsignedBigInteger('origin_airport_id')->index();
            $table->date('departure_date');
            $table->time('departure_time');
            $table->unsignedBigInteger('destination_airport_id')->index();
            $table->date('arrival_date');
            $table->time('arrival_time');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->unsignedBigInteger('updated_by_id')->index()->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_flight_schedules');
    }
};
