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
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('flight_info')->nullable();
            $table->string('ckin_num')->nullable();
            $table->string('ldm')->nullable();
            $table->string('email_id')->nullable();
            $table->string('email_type')->nullable();
            $table->string('edited_by_email')->nullable();
            $table->unsignedBigInteger('created_by_email')->nullable();
            $table->unsignedBigInteger('flight_schedule_id')->nullable();
            $table->unsignedBigInteger('flight_schedule_flight_id')->nullable();
            $table->unsignedBigInteger('prev_flight_id')->nullable();
            $table->unsignedBigInteger('next_flight_id')->nullable();
            $table->unsignedBigInteger('aircraft_id')->nullable();
            $table->unsignedBigInteger('aircraft_type_id')->nullable();
            $table->unsignedBigInteger('flight_number_id')->nullable();
            $table->unsignedBigInteger('departure_airport_id')->nullable();
            $table->unsignedBigInteger('arrival_airport_id')->nullable();
            $table->unsignedBigInteger('diverted_airport_id')->nullable();
            $table->date('departure_date')->nullable();
            $table->dateTime('std')->nullable();
            $table->dateTime('ptd')->nullable();
            $table->dateTime('etd')->nullable();
            $table->dateTime('atd')->nullable();
            $table->dateTime('abn')->nullable();
            $table->date('arrival_date')->nullable();
            $table->dateTime('sta')->nullable();
            $table->dateTime('pta')->nullable();
            $table->dateTime('eta')->nullable();
            $table->dateTime('tdn')->nullable();
            $table->dateTime('ata')->nullable();
            $table->unsignedBigInteger('capacity_a')->nullable();
            $table->unsignedBigInteger('capacity_c')->nullable();
            $table->unsignedBigInteger('capacity_w')->nullable();
            $table->unsignedBigInteger('capacity_y')->nullable();
            $table->unsignedBigInteger('pax_a_booked')->nullable();
            $table->unsignedBigInteger('pax_c_booked')->nullable();
            $table->unsignedBigInteger('pax_w_booked')->nullable();
            $table->unsignedBigInteger('pax_y_booked')->nullable();
            $table->unsignedBigInteger('pax_inf_booked')->nullable();
            $table->unsignedBigInteger('pax_a_actual')->nullable();
            $table->unsignedBigInteger('pax_c_actual')->nullable();
            $table->unsignedBigInteger('pax_w_actual')->nullable();
            $table->unsignedBigInteger('pax_y_actual')->nullable();
            $table->unsignedBigInteger('pax_jmp_actual')->nullable();
            $table->unsignedBigInteger('pax_inf_actual')->nullable();
            $table->unsignedBigInteger('pax_adults_actual')->nullable();
            $table->unsignedBigInteger('pax_m_actual')->nullable();
            $table->unsignedBigInteger('pax_f_actual')->nullable();
            $table->unsignedBigInteger('pax_ch_actual')->nullable();
            $table->unsignedBigInteger('pax_mvt_total')->nullable();
            $table->unsignedBigInteger('pax_mvt_inf')->nullable();
            $table->unsignedBigInteger('baggage')->nullable();
            $table->unsignedBigInteger('baggage_pcs')->nullable();
            $table->unsignedBigInteger('cargo')->nullable();
            $table->unsignedBigInteger('cargo_pcs')->nullable();
            $table->string('eic')->nullable();
            $table->string('mail')->nullable();
            $table->unsignedBigInteger('cmp_total_wt')->nullable();
            $table->unsignedBigInteger('cmp_1_wt')->nullable();
            $table->unsignedBigInteger('cmp_2_wt')->nullable();
            $table->unsignedBigInteger('cmp_3_wt')->nullable();
            $table->unsignedBigInteger('cmp_4_wt')->nullable();
            $table->unsignedBigInteger('cmp_5_wt')->nullable();
            $table->unsignedBigInteger('deportees')->nullable();
            $table->unsignedBigInteger('fob')->nullable();
            $table->unsignedBigInteger('in_tanks')->nullable();
            $table->unsignedBigInteger('uplifted')->nullable();
            $table->unsignedBigInteger('tof')->nullable();
            $table->unsignedBigInteger('taxi')->nullable();
            $table->unsignedBigInteger('block')->nullable();
            $table->unsignedBigInteger('trip')->nullable();
            $table->unsignedBigInteger('eet')->nullable();
            $table->unsignedBigInteger('altn')->nullable();
            $table->unsignedBigInteger('utilised')->nullable();
            $table->unsignedBigInteger('defuel')->nullable();
            $table->unsignedBigInteger('rf')->nullable();
            $table->unsignedBigInteger('pic')->nullable();
            $table->unsignedBigInteger('pic_arr')->nullable();
            $table->unsignedBigInteger('gate_boarding')->nullable();
            $table->unsignedBigInteger('gate_parking')->nullable();
            $table->unsignedBigInteger('is_diversion')->nullable();
            $table->unsignedBigInteger('diversion')->nullable();
            $table->unsignedBigInteger('closed_sales')->nullable();
            $table->string('dow')->nullable();
            $table->string('doi')->nullable();
            $table->unsignedBigInteger('mtow')->nullable();
            $table->unsignedBigInteger('rtow')->nullable();
            $table->string('remark')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('cancellation_received_at')->nullable();
            $table->string('sod_completed')->nullable();
            $table->unsignedBigInteger('removed_by_schedule_id')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->string('departure_date_type')->nullable();
            $table->string('arrival_date_type')->nullable();
            $table->string('departure_local_date')->nullable();
            $table->string('departure_local_time')->nullable();
            $table->string('arrival_local_date')->nullable();
            $table->string('arrival_local_time')->nullable();
            $table->unsignedBigInteger('flight_parent')->nullable();
            $table->string('catering')->nullable();
            $table->unsignedBigInteger('diverted_airport')->nullable();
            $table->unsignedBigInteger('arrival_airport')->nullable();
            $table->unsignedBigInteger('departure_airport')->nullable();
            $table->string('next_flight')->nullable();
            $table->timestamps();


//            $table->foreign('departure_airport')->references('id')->on('airports')->onDelete('set null');
//            $table->foreign('arrival_airport')->references('id')->on('airports')->onDelete('set null');
//            $table->foreign('aircraft_id')->references('id')->on('aircraft')->onDelete('set null');
//            $table->foreign('aircraft_type_id')->references('id')->on('aircraft_types')->onDelete('set null');
//            $table->foreign('flight_number_id')->references('id')->on('flight_numbers')->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
