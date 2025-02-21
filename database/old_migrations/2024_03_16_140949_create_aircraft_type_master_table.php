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
        Schema::create('aircraft_type_master', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('iata')->nullable();
            $table->string('icao')->nullable();
            $table->integer('config_a')->nullable();
            $table->integer('config_c')->default(0);
            $table->integer('config_w')->nullable();
            $table->integer('config_y')->default(180);
            $table->unsignedBigInteger('min_ccm')->nullable();
            $table->unsignedBigInteger('policy_ccm')->nullable();
            $table->unsignedBigInteger('min_fcm')->nullable();
            $table->unsignedBigInteger('policy_fcm')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft_type_master');
    }
};
