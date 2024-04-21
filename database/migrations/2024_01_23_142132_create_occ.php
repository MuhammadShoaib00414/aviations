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
        Schema::create('occ', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('flight_id')->nullable();
            $table->date('date')->nullable();
            $table->string('airline')->nullable();
            $table->string('airport')->nullable();
            $table->string('type_departure_arrival')->nullable();
            $table->string('broadcast_message')->nullable();

            $table->foreign('flight_id')->references('id')->on('flights')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('occ');
    }
};
