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
            $table->string('prepared_by')->nullable();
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
            $table->integer('total_traffic_load')->nullable();
            $table->integer('dry_operating_weight')->nullable();
            $table->integer('take_off_fuel')->nullable();
            $table->integer('trip_fuel')->nullable();
            $table->float('bi')->nullable();
            $table->float('doi')->nullable();
            $table->float('dli')->nullable();
            $table->float('lizfw')->nullable();
            $table->float('macdlw')->nullable();
            $table->float('maczfw')->nullable();
            $table->float('litow')->nullable();
            $table->float('mactow')->nullable();
            $table->float('lilaw')->nullable();
            $table->float('maclaw')->nullable();
            $table->float('zfmac_1')->nullable();
            $table->float('zfmac_2')->nullable();
            $table->float('zfmac_3')->nullable();
            $table->float('tomac_1')->nullable();
            $table->float('tomac_2')->nullable();
            $table->float('tomac_3')->nullable();
            $table->float('ldmac_1')->nullable();
            $table->float('ldmac_2')->nullable();
            $table->integer('smlaa_underload_before_lmc')->nullable();
            $table->integer('smlaa_taxi_fuel')->nullable();
            $table->integer('smlaa_taxi_wgt')->nullable();
            $table->integer('smlaa_max')->nullable();
            $table->integer('smlaa_pax')->nullable();
            $table->integer('smlaa_jmp')->nullable();
            $table->integer('smlaa_crw')->nullable();
            $table->integer('smlaa_pad')->nullable();
            $table->integer('smlaa_si_dow')->nullable();
            $table->float('smlaa_doi')->nullable();
            $table->integer('smlaa_dlw')->nullable();
            $table->float('smlaa_dli')->nullable();
            $table->float('smlaa_macdl')->nullable();
            $table->integer('smlaa_ath_potable_water')->nullable();
            $table->string('smlaa_pantry_code')->nullable();
            $table->integer('smlaa_pantry_effect_1')->nullable();
            $table->float('smlaa_pantry_effect_2')->nullable();
            $table->string('smlaa_crew_code')->nullable();
            $table->integer('smlaa_ath_c')->nullable();
            $table->integer('smlaa_m')->nullable();
            $table->integer('smlaa_b')->nullable();
            $table->integer('smlaa_o')->nullable();
            $table->integer('smlaa_t')->nullable();
            $table->integer('smlaa_pax_weights_used_m')->nullable();
            $table->integer('smlaa_pax_weights_used_f')->nullable();
            $table->integer('smlaa_pax_weights_used_c')->nullable();
            $table->integer('smlaa_pax_weights_used')->nullable();
            $table->float('smlaa_average_bags_weights_used')->nullable();
            $table->integer('smlaa_ioannis_1')->nullable();
            $table->integer('smlaa_ioannis_2')->nullable();
            $table->integer('smlaa_ioannis_3')->nullable();
            $table->string('smlaa_notoc')->nullable();
            $table->integer('smlaa_saleable_configuration_1')->nullable();
            $table->integer('smlaa_saleable_configuration_2')->nullable();
            $table->float('smlaa_fuel_density')->nullable();
            $table->string('from')->nullable();
            $table->string('to')->nullable();
            $table->string('flight')->nullable();
            $table->integer('flight_day')->nullable();
            $table->string('a_c_reg')->nullable();
            $table->string('version')->nullable();
            $table->string('crew')->nullable();
            $table->string('flight_date')->nullable();
            $table->string('captains_name')->nullable();
            $table->string('captain')->nullable();
            $table->string('time')->nullable();
            $table->integer('zero_fuel_weight_actual_max')->nullable();
            $table->integer('zero_fuel_weight_actual_adj')->nullable();
            $table->integer('zero_fuel_weight_actual')->nullable();
            $table->integer('zero_fuel_weight_max')->nullable();
            $table->integer('take_off_weight_actual_max')->nullable();
            $table->integer('take_off_weight_actual_adj')->nullable();
            $table->integer('landing_weight_actual_max')->nullable();
            $table->integer('landing_weight_actual_adj')->nullable();
            $table->integer('landing_weight_actual')->nullable();
            $table->integer('landing_weight_max')->nullable();

            $table->string('ac_type')->nullable();
            $table->string('landing_togw')->nullable();


            $table->integer('mtow')->nullable();
            $table->integer('mlw')->nullable();
            $table->integer('eet')->nullable();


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
