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
        Schema::create('flight_comm_ckin', function (Blueprint $table) {
            $table->id();
            $table->string('cfg_a')->nullable();
            $table->string('cfg_b')->nullable();
            $table->string('cfg_c')->nullable();
            $table->string('cfg_d')->nullable();
            $table->enum('secured_at_ckin', ['yes', 'no'])->nullable();
            $table->enum('secured_at_gate', ['yes', 'no'])->nullable();
            $table->string('desk_no')->nullable();
            $table->string('desk_used')->nullable();
            $table->string('ckin_opened')->nullable();
            $table->string('ckin_closed')->nullable();
            $table->string('gate_opened')->nullable();
            $table->string('gate_closed')->nullable();
            $table->string('bdg_started')->nullable();
            $table->string('bdg_completed')->nullable();
            $table->string('ckin_staff')->nullable();
            $table->string('gate_staff')->nullable();
            $table->string('spvr')->nullable();
            $table->string('spvr_remark')->nullable();

            $table->integer('booked_pax_a')->nullable();
            $table->integer('booked_pax_b')->nullable();
            $table->integer('booked_pax_c')->nullable();
            $table->integer('booked_pax_d')->nullable();
            $table->integer('booked_pax_total_a')->nullable();
            $table->integer('booked_pax_inf_a')->nullable();
            $table->integer('booked_pax_e')->nullable();
            $table->integer('booked_pax_f')->nullable();
            $table->integer('booked_pax_g')->nullable();
            $table->integer('booked_pax_h')->nullable();
            $table->integer('booked_pax_total_b')->nullable();
            $table->integer('booked_pax_inf_b')->nullable();
            $table->integer('book_pax_total_a')->nullable();
            $table->integer('book_pax_total_b')->nullable();
            $table->integer('book_pax_total_c')->nullable();
            $table->integer('book_pax_total_d')->nullable();
            $table->integer('booked_pax_total_total')->nullable();
            $table->integer('booked_pax_total_inf')->nullable();
            $table->integer('booked_pax_available_a')->nullable();
            $table->integer('booked_pax_available_b')->nullable();
            $table->integer('booked_pax_available_c')->nullable();
            $table->integer('booked_pax_available_d')->nullable();
            $table->integer('booked_pax_available_total')->nullable();
            $table->integer('booked_pax_available_inf')->nullable();

            $table->integer('actual_pax_a')->nullable();
            $table->integer('actual_pax_b')->nullable();
            $table->integer('actual_pax_c')->nullable();
            $table->integer('actual_pax_d')->nullable();
            $table->integer('actual_pax_total')->nullable();
            $table->integer('actual_pax_inf')->nullable();
            $table->integer('actual_pax_jmp')->nullable();
            $table->integer('actual_pax_e')->nullable();
            $table->integer('actual_pax_f')->nullable();
            $table->integer('actual_pax_g')->nullable();
            $table->integer('actual_pax_h')->nullable();
            $table->integer('actual_pax_total_a')->nullable();
            $table->integer('actual_pax_inf_a')->nullable();
            $table->integer('actual_pax_jmp_a')->nullable();
            $table->integer('actual_pax_total_b')->nullable();
            $table->integer('actual_pax_total_c')->nullable();
            $table->integer('actual_pax_total_d')->nullable();
            $table->integer('actual_pax_total_e')->nullable();
            $table->integer('actual_pax_total_total')->nullable();
            $table->integer('actual_pax_total_inf')->nullable();
            $table->integer('actual_pax_total_jmp')->nullable();
            $table->integer('actual_pax_available_a')->nullable();
            $table->integer('actual_pax_available_b')->nullable();
            $table->integer('actual_pax_available_c')->nullable();
            $table->integer('actual_pax_available_d')->nullable();
            $table->integer('actual_pax_available_total')->nullable();
            $table->integer('actual_pax_available_inf')->nullable();
            $table->integer('actual_pax_available_jmp')->nullable();

            $table->string('special')->nullable();
            $table->string('booking_status')->nullable();
            $table->string('schedule_info')->nullable();
            $table->string('docs_check')->nullable();
            $table->string('ramp_special')->nullable();
            $table->string('other')->nullable();

            $table->integer('pax_type_a')->nullable();
            $table->integer('pax_type_b')->nullable();
            $table->integer('pax_type_c')->nullable();
            $table->integer('pax_type_d')->nullable();
            $table->integer('pax_type_total')->nullable();
            $table->integer('pax_type_inf')->nullable();
            $table->integer('pax_type_jmp')->nullable();
            $table->integer('pax_type_e')->nullable();
            $table->integer('pax_type_f')->nullable();
            $table->integer('pax_type_g')->nullable();
            $table->integer('pax_type_h')->nullable();
            $table->integer('pax_type_total_a')->nullable();
            $table->integer('pax_type_inf_a')->nullable();
            $table->integer('pax_type_jmp_a')->nullable();
            $table->integer('pax_type_total_1')->nullable();
            $table->integer('pax_type_total_2')->nullable();
            $table->integer('pax_type_total_3')->nullable();
            $table->integer('pax_type_total_4')->nullable();
            $table->integer('pax_type_total_total_1')->nullable();
            $table->integer('pax_type_total_inf_1')->nullable();
            $table->integer('pax_type_total_jmp_2')->nullable();

            $table->integer('zone_setting_a')->nullable();
            $table->integer('zone_setting_b')->nullable();
            $table->integer('zone_setting_c')->nullable();
            $table->integer('zone_setting_d')->nullable();
            $table->integer('zone_setting_e')->nullable();
            $table->integer('zone_setting_f')->nullable();
            $table->integer('zone_setting_g')->nullable();
            $table->integer('zone_setting_h')->nullable();
            $table->integer('zone_setting_i')->nullable();
            $table->integer('zone_setting_j')->nullable();
            $table->integer('zone_setting_k')->nullable();
            $table->integer('zone_setting_l')->nullable();
            $table->integer('zone_setting_total_a')->nullable();
            $table->integer('zone_setting_total_b')->nullable();
            $table->integer('zone_setting_total_c')->nullable();
            $table->integer('zone_setting_total_d')->nullable();
            $table->integer('zone_setting_total_e')->nullable();
            $table->integer('zone_setting_total_f')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_comm_ckin');
    }
};
