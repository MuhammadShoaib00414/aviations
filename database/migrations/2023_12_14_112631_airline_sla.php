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
        //
        Schema::create('airline_sla', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('airport_id')->nullable();
            $table->unsignedBigInteger('airline_id')->nullable();
            $table->unsignedBigInteger('service_id')->nullable();
            $table->foreign('airport_id')->references('id')->on('airports')->onDelete('cascade');
            $table->foreign('airline_id')->references('id')->on('airline')->onDelete('cascade'); 
            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');       
            $table->timestamps();
        });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('airline_sla');
    }
};
