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
        Schema::create('staff_airport', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Reference to staff
            $table->unsignedBigInteger('airport_id'); // Reference to airport
            $table->timestamps();

            // Add foreign key constraints (optional, if corresponding tables exist)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('airport_id')->references('id')->on('airports')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('staff_airport');
    }
};
