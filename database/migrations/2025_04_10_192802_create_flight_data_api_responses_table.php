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
        Schema::create('flight_data_api_responses', function (Blueprint $table) {
            $table->id();
            $table->integer('flight_id')->default(0);
            $table->string('flight_info')->nullable();
            $table->longText('api_response')->nullable();
            $table->string('call_function')->nullable();
            $table->string('type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_aware_responses');
    }
};
