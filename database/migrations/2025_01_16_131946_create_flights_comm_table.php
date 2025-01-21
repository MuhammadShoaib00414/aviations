<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::create('flights_comm', function (Blueprint $table) {
            $table->id();
            $table->integer('flight_id')->nullable();
            $table->enum('source', ['flight_watch', 'manual', 'auto', 'flight_comm'])->nullable();
            $table->string('checked_by')->nullable();
            $table->string('approved_by')->nullable();
            $table->integer('edno')->nullable();
            $table->integer('load_in_compartments')->nullable();
            $table->integer('compartment_1')->nullable();
            $table->integer('compartment_3')->nullable();
            $table->integer('compartment_4')->nullable();
            $table->integer('compartment_5')->nullable();
            $table->integer('compartment_0')->nullable();
            $table->integer('passenger_cabin_bag')->nullable();
            $table->integer('male')->nullable();
            $table->integer('male_cabin_bag')->nullable();
            $table->integer('female')->nullable();
            $table->integer('total_passengers')->nullable();
            $table->integer('extra')->nullable();
            $table->string('from')->nullable();
            $table->string('to')->nullable();
            $table->string('flight')->nullable();
            $table->string('flight_day')->nullable();
            $table->string('a_c_reg')->nullable();
            $table->string('version')->nullable();
            $table->string('crew')->nullable();
            $table->string('flight_date')->nullable();
            $table->string('time')->nullable();
            $table->integer('total_traffic_load')->nullable();
            $table->integer('dry_operating_weight')->nullable();
            $table->integer('zero_fuel_weight_actual_max')->nullable();
            $table->integer('zero_fuel_weight_actual_adj')->nullable();
            $table->integer('take_off_fuel')->nullable();
            $table->integer('take_off_weight_actual_max')->nullable();
            $table->integer('take_off_weight_actual_adj')->nullable();
            $table->integer('trip_fuel')->nullable();
            $table->integer('landing_weight_actual_max')->nullable();
            $table->integer('landing_weight_actual_adj')->nullable();
            $table->string('captains_name')->nullable();
            $table->string('captain')->nullable();
            $table->string('dow')->nullable();
            $table->string('doi')->nullable();
            $table->string('mtow')->nullable();
            $table->string('mlw')->nullable();
            $table->string('to_fuel')->nullable();
            $table->string('taxi_fuel')->nullable();
            $table->string('eet')->nullable();
            $table->timestamps();
        });

    }


 
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights_comm');
    }
};
