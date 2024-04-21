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
        Schema::create('aircraft', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('iata_code')->nullable();
            $table->string('icao_code')->nullable();
            $table->unsignedBigInteger('airline_id')->nullable();
            $table->string('mvt_name')->nullable();
            $table->string('hex_code')->nullable();
            $table->unsignedBigInteger('aircraft_type_id')->nullable();
            $table->unsignedBigInteger('engine_id')->nullable();
            $table->boolean('wide_board')->nullable();
            $table->boolean('flexi_config')->nullable();
            $table->date('delivery_date')->nullable();
            $table->string('email_recipients')->nullable();
            $table->boolean('stop_emails')->nullable();
            $table->boolean('aisles')->nullable();
            $table->string('noise_category')->nullable();
            $table->string('decks')->nullable();
            $table->string('cargo_compartments')->nullable();
            $table->string('cargo_volume')->nullable();
            $table->string('hourly_fuel_consumption')->nullable();
            $table->string('msn')->nullable();
            $table->string('line_number')->nullable();
            $table->date('first_flight')->nullable();
            $table->unsignedTinyInteger('airframe_status')->nullable();
            $table->unsignedBigInteger('min_fcm')->nullable();
            $table->unsignedBigInteger('min_ccm')->nullable();
            $table->string('config_f')->nullable();
            $table->string('config_c')->nullable();
            $table->string('config_w')->nullable();
            $table->string('config_y')->nullable();
            $table->text('config_a_details')->nullable();
            $table->text('config_c_details')->nullable();
            $table->text('config_w_details')->nullable();
            $table->text('config_y_details')->nullable();
            $table->unsignedBigInteger('order')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('airline_id')->references('id')->on('airline')->onDelete('cascade');
            $table->foreign('aircraft_type_id')->references('id')->on('aircraft_types')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft');
    }
};
