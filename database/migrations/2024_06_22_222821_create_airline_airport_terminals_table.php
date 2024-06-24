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
        Schema::create('airline_airport_terminals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_airport_airline_mapping_id');
            $table->unsignedBigInteger('airport_terminal_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airline_airport_terminals');
    }
};
