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
        Schema::create('pts', function (Blueprint $table) {
            $table->id(); 
            $table->unsignedBigInteger('flight_id')->nullable();
            $table->boolean('utc_or_local')->nullable();
            $table->time('jetway_steps')->nullable();
            $table->time('jetway_on')->nullable();
            $table->time('back_steps_used')->nullable();
            $table->time('first_pax_off')->nullable();
            $table->time('last_pax_off')->nullable();
            $table->time('clearners_on_board')->nullable();
            $table->time('clearners_off_board')->nullable();
            $table->time('fueling_start')->nullable();
            $table->time('fueling_completed')->nullable();
            $table->time('gate_open')->nullable();
            $table->time('crew_at_gate')->nullable();
            $table->time('boarding_start_time')->nullable();
            $table->time('pre_boarding_started')->nullable();
            $table->time('first_pax_boarding_at_gate')->nullable();
            $table->time('last_pax_boarding_at_gate')->nullable();
            $table->time('first_pax_on_board')->nullable();
            $table->time('last_pax_on_board')->nullable();
            $table->time('accepted_pax')->nullable();
            $table->time('first_bag_loaded')->nullable();
            $table->time('last_bag_loaded')->nullable();
            $table->time('gate_bags_collects_by_loading_team')->nullable();
            $table->time('bag_search_started')->nullable();
            $table->time('bag_search_finished')->nullable();
            $table->time('loadsheet_on_board')->nullable();
            $table->time('all_doors_closed')->nullable();
            $table->time('jetway_steps_off')->nullable();
            $table->time('tug_connected')->nullable();
            $table->time('final_walk_around')->nullable();
            $table->time('pilot_headset')->nullable();
            $table->time('ready_to_go')->nullable();
            $table->time('pushback')->nullable();
            $table->time('cabin_bags_at_checkin')->nullable();
            $table->time('cabin_bags_at_gate')->nullable();
            $table->boolean('all_doors_and_panels_are_closed')->nullable();
            $table->time('ckin_open')->nullable();
            $table->time('ckin_closed')->nullable();
            $table->string('mhb_ahl')->nullable();
            $table->string('mhb_ohd')->nullable();
            $table->string('mhb_dhr')->nullable();

            $table->foreign('flight_id')->references('id')->on('flights')->onDelete('cascade');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pts');
    }
};
