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
        Schema::create('flight_numbers', function (Blueprint $table) {
            $table->id();
            $table->string('flight_number');
            $table->unsignedBigInteger('flight_type_id')->nullable();
            $table->unsignedBigInteger('airline_id')->nullable();
            $table->unsignedBigInteger('flight_sector_id')->nullable();
            $table->unsignedBigInteger('flight_route_id')->nullable();
            $table->unsignedBigInteger('departure_airport_id')->nullable();
            $table->unsignedBigInteger('arrival_airport_id')->nullable();
            $table->string('bound')->nullable();
            $table->string('cs')->nullable();
            $table->string('duration')->nullable();
            $table->string('distance')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('flight_type_id')->references('id')->on('flight_types')->onDelete('set null');
            $table->foreign('departure_airport_id')->references('id')->on('airports')->onDelete('set null');
            $table->foreign('arrival_airport_id')->references('id')->on('airports')->onDelete('set null');
            $table->foreign('airline_id')->references('id')->on('airline')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_numbers');
    }
};
