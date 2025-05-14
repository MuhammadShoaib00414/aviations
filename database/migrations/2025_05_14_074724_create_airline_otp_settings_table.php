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
        Schema::create('airline_otp_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('otp_data')->default(false);
            $table->unsignedBigInteger('airline_id');
            $table->json('airport_id')->nullable();
            $table->string('call_sign');
            $table->boolean('call_sign_operator')->default(false);
            $table->timestamps();
            $table->foreign('airline_id')->references('id')->on('airline')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airline_otp_settings');
    }
};
