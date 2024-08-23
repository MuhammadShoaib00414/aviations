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
        Schema::create('roaster_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('roaster_id');
            $table->unsignedBigInteger('flight_id');
            $table->unsignedBigInteger('service_id');
            $table->timestamps();

            // Foreign keys
            $table->foreign('roaster_id')->references('id')->on('roasters')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roaster_services');
    }
};
