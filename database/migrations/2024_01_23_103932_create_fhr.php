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
        Schema::create('fhr', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id')->nullable();
            $table->string('missed_artsg')->nullable();
            $table->string('delay_explanation')->nullable();
            $table->string('checkin_issue')->nullable();
            $table->string('ramp')->nullable();
            $table->string('safety')->nullable();
            $table->string('other')->nullable();
            $table->string('invol_denied_boarding')->nullable();


            $table->foreign('flight_id')->references('id')->on('flights')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fhr');
    }
};
