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
        Schema::create('aircraft_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->unsignedBigInteger('airline_id')->nullable();
            $table->string('iata_name')->nullable();
            $table->string('icao')->nullable();
            $table->boolean('wide_board')->default(0);
            $table->boolean('flexi_config')->default(0);
            $table->integer('config_a')->nullable();
            $table->integer('config_c')->default(0);
            $table->integer('config_w')->nullable();
            $table->integer('config_y')->default(180);
            $table->text('config_a_details')->nullable();
            $table->text('config_c_details')->nullable();
            $table->text('config_w_details')->nullable();
            $table->text('config_y_details')->nullable();
            $table->unsignedBigInteger('min_ccm')->nullable();
            $table->unsignedBigInteger('policy_ccm')->nullable();
            $table->unsignedBigInteger('min_fcm')->nullable();
            $table->unsignedBigInteger('policy_fcm')->nullable();
            $table->char('wake_category', 1)->nullable();
            $table->text('details')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('airline_id')->references('id')->on('airline')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft_types');
    }
};
