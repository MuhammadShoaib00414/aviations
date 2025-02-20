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
        Schema::create('import_flight_schedule_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('import_flight_schedule_id')->index();
            $table->unsignedBigInteger('airline_id')->index();
            $table->unsignedBigInteger('flight_number_id')->index();
            $table->date('from_date');
            $table->date('to_date');
            $table->string('schedule_days');
            $table->unsignedBigInteger('origin_airport_id')->index();
            $table->time('departure_time');
            $table->unsignedBigInteger('destination_airport_id')->index();
            $table->time('arrival_time');
            $table->unsignedBigInteger('aircraft_type_id')->index()->nullable();
            $table->unsignedBigInteger('aircraft_id')->index()->nullable();
            $table->string('cfg_c',100)->nullable();
            $table->string('cfg_f',100)->nullable();
            $table->string('cfg_w',100)->nullable();
            $table->string('cfg_y',100)->nullable();
            $table->string('notes')->nullable();
            $table->unsignedBigInteger('total_flights')->nullable();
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
        Schema::dropIfExists('import_flight_schedule_details');
    }
};
