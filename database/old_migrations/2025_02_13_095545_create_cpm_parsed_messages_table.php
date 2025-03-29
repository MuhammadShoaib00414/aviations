<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('cpm_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id');
            $table->string('flight_number')->nullable();         // e.g. "CPM"
            $table->string('departure_code')->nullable();       // e.g. "IB0758" or "BA963"
            $table->string('arrival_code')->nullable();    // e.g. "01"
            $table->string('flight_date')->nullable();     // e.g. "ECNVS" or "GEUUH"
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cpm_parsed_messages');
    }
};
