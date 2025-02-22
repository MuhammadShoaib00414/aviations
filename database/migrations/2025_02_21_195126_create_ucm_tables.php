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
        // Create the UCM Messages table
        Schema::create('ucm_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id');
            $table->string('flight_number');
            $table->string('flight_date');
            $table->string('aircraft_registration')->nullable();
            $table->string('departure_airport');
            $table->timestamps();
        });

        // Create the ULD Movements table
        Schema::create('ucm_uld_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ucm_id')->constrained('ucm_messages')->onDelete('cascade');
            $table->string('uld_number');
            $table->string('destination');
            $table->string('position');
            $table->timestamps();
        });

        // Create the database view  
    }

    public function down(): void
    {
        // Drop tables
        Schema::dropIfExists('ucm_uld_movements');
        Schema::dropIfExists('ucm_messages');
    }
};
