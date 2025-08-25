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
        Schema::create('loadsheets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('message_id'); // Reference to the original message
            $table->unsignedBigInteger('flight_id')->nullable(); // Reference to flight
            
            // Basic flight information
            $table->string('from')->nullable();
            $table->string('to')->nullable();
            $table->string('flight')->nullable();
            $table->string('a_c_reg')->nullable();
            $table->string('ac_type')->nullable();
            $table->string('version')->nullable();
            $table->string('crew')->nullable();
            $table->date('flight_date')->nullable();
            $table->time('time')->nullable();
            
            // File and document information
            $table->string('file_type')->nullable();
            $table->string('edno')->nullable();
            $table->string('prepared_by')->nullable();
            $table->string('checked_by')->nullable();
            $table->string('approved_by')->nullable();
            $table->string('captains_name')->nullable();
            
            // Fuel information
            $table->integer('trip_fuel')->nullable();
            $table->integer('take_off_fuel')->nullable();
            $table->integer('taxi_fuel')->nullable();
            
            // Weight information
            $table->integer('total_traffic_load')->nullable();
            $table->integer('dry_operating_weight')->nullable();
            $table->integer('landing_togw')->nullable();
            $table->integer('zero_fuel_weight_actual')->nullable();
            $table->integer('zero_fuel_weight_max')->nullable();
            $table->integer('take_off_weight_actual')->nullable();
            $table->integer('take_off_weight_max')->nullable();
            $table->integer('landing_weight_actual')->nullable();
            $table->integer('landing_weight_max')->nullable();
            
            // Compartment information
            $table->integer('load_in_compartments')->nullable();
            $table->integer('compartment_1')->nullable();
            $table->integer('compartment_2')->nullable();
            $table->integer('compartment_3')->nullable();
            $table->integer('compartment_4')->nullable();
            $table->integer('compartment_5')->nullable();
            $table->integer('compartment_0')->nullable();
            
            // Passenger information
            $table->integer('passenger_cabin_bag')->nullable();
            $table->integer('male')->nullable();
            $table->integer('female')->nullable();
            $table->integer('male_cabin_bag')->nullable();
            $table->integer('total_passengers')->nullable();
            $table->integer('extra')->nullable();
            $table->integer('jmp')->nullable();
            
            // Zone seating
            $table->integer('zone_seat_a')->nullable();
            $table->integer('zone_seat_b')->nullable();
            $table->integer('zone_seat_c')->nullable();
            $table->integer('zone_seat_d')->nullable();
            
            // MAC values
            $table->decimal('bi', 8, 2)->nullable();
            $table->decimal('doi', 8, 2)->nullable();
            $table->decimal('dli', 8, 2)->nullable();
            $table->decimal('lizfw', 8, 2)->nullable();
            $table->decimal('macdlw', 8, 2)->nullable();
            $table->decimal('maczfw', 8, 2)->nullable();
            $table->decimal('litow', 8, 2)->nullable();
            $table->decimal('mactow', 8, 2)->nullable();
            $table->decimal('lilaw', 8, 2)->nullable();
            $table->decimal('maclaw', 8, 2)->nullable();
            
            // ZFMAC values
            $table->decimal('zfmac_1', 8, 2)->nullable();
            $table->decimal('zfmac_2', 8, 2)->nullable();
            $table->decimal('zfmac_3', 8, 2)->nullable();
            
            // TOMAC values
            $table->decimal('tomac_1', 8, 2)->nullable();
            $table->decimal('tomac_2', 8, 2)->nullable();
            $table->decimal('tomac_3', 8, 2)->nullable();
            
            // LD values
            $table->decimal('ldmac_1', 8, 2)->nullable();
            $table->decimal('ldmac_2', 8, 2)->nullable();
            
            // SMAA specific fields
            $table->integer('smlaa_underload_before_lmc')->nullable();
            $table->integer('smlaa_taxi_fuel')->nullable();
            $table->integer('smlaa_taxi_wgt')->nullable();
            $table->integer('smlaa_max')->nullable();
            $table->integer('smlaa_pax')->nullable();
            $table->integer('smlaa_jmp')->nullable();
            $table->integer('smlaa_crw')->nullable();
            $table->integer('smlaa_pad')->nullable();
            $table->integer('smlaa_si_dow')->nullable();
            $table->decimal('smlaa_doi', 8, 2)->nullable();
            $table->integer('smlaa_dlw')->nullable();
            $table->decimal('smlaa_dli', 8, 2)->nullable();
            $table->decimal('smlaa_macdl', 8, 2)->nullable();
            $table->string('smlaa_ath_potable_water')->nullable();
            $table->string('smlaa_pantry_code')->nullable();
            $table->decimal('smlaa_pantry_effect_1', 8, 2)->nullable();
            $table->decimal('smlaa_pantry_effect_2', 8, 2)->nullable();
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
            $table->decimal('smlaa_average_bags_weights_used', 8, 2)->nullable();
            $table->integer('smlaa_ioannis_1')->nullable();
            $table->integer('smlaa_ioannis_2')->nullable();
            $table->integer('smlaa_ioannis_3')->nullable();
            $table->string('smlaa_notoc')->nullable();
            $table->integer('smlaa_saleable_configuration_1')->nullable();
            $table->integer('smlaa_saleable_configuration_2')->nullable();
            $table->decimal('smlaa_fuel_density', 8, 2)->nullable();
            
            // Additional fields
            $table->string('notoc')->nullable();
            $table->decimal('zfw_limit_index', 8, 2)->nullable();
            $table->decimal('zfw_limit_value', 8, 2)->nullable();
            $table->decimal('tow_limit_index', 8, 2)->nullable();
            $table->decimal('tow_limit_value', 8, 2)->nullable();
            
            // Raw message content for reference
            $table->text('raw_message')->nullable();
            
            // Processing metadata
            $table->timestamp('processed_at')->nullable();
            $table->text('processing_errors')->nullable();
            
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['message_id']);
            $table->index(['flight_id']);
            $table->index(['flight', 'flight_date']);
            $table->index(['a_c_reg']);
            $table->index(['processed_at']);
            
            // Foreign key constraints
            $table->foreign('message_id')->references('id')->on('messages')->onDelete('cascade');
            $table->foreign('flight_id')->references('id')->on('flights')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loadsheets');
    }
};
