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
        Schema::create('t_r_c_s', function (Blueprint $table) {
            $table->id();
     
            $table->unsignedBigInteger('flight_id')->nullable();
            $table->string('name')->nullable();
            $table->string('mobile')->nullable();

            $table->string('remarks')->nullable();
            $table->string('crew')->nullable();
            $table->string('pantry')->nullable();
            $table->string('uplifted')->nullable();
            $table->string('captain')->nullable();
            $table->string('dow')->nullable();
            $table->string('doi_trc')->nullable();
            $table->string('mtow')->nullable();
            $table->string('rtow')->nullable();
            $table->string('taxi')->nullable();
            $table->string('block')->nullable();
            $table->string('altn')->nullable();
            $table->string('take_off')->nullable();
            $table->string('trip')->nullable();
            $table->string('eet')->nullable();
            $table->string('file_name')->nullable();

            
            $table->foreign('flight_id')->references('id')->on('flights')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_r_c_s');
    }
};
