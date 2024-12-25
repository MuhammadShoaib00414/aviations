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
            $table->unsignedBigInteger('employee_id'); // Reference to staff
            $table->unsignedBigInteger('airport_id'); // Reference to airport
            $table->unsignedBigInteger('airline_id'); // Reference to airline
            $table->timestamps();

            // Add foreign key constraints
            $table->foreign('employee_id')->references('id')->on('hrm_employees')->onDelete('cascade');
            $table->foreign('airport_id')->references('id')->on('airports')->onDelete('cascade');
            $table->foreign('airline_id')->references('id')->on('airline')->onDelete('cascade');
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
