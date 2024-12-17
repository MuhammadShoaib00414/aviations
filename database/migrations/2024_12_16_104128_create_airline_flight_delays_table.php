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
        Schema::create('airline_flight_delays', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('airline_id')->nullable();
            $table->bigInteger('flight_id')->nullable();
            $table->string('delay_type')->nullable();
            $table->string('delay_code')->nullable();
            $table->string('delay_date')->nullable();
            $table->timestamp('created_by')->nullable();
            $table->timestamp('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airline_flight_delays');
    }
};
