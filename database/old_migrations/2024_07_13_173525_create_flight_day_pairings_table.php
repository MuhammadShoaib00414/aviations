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
        Schema::create('flight_day_pairings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id')->index();
            $table->unsignedBigInteger('pairing_flight_id')->index();
            $table->date('pairing_date')->nullable();
            $table->unsignedBigInteger('created_by_id')->nullable();
            $table->enum('type', ['Pair', 'Unpair'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_day_pairings');
    }
};
