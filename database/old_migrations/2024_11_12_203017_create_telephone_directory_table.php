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
        Schema::create('telephone_directory', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('airline_id')->nullable();
            $table->unsignedBigInteger('airport_id')->nullable();
            $table->string('department_id')->nullable();
            $table->string('staff')->nullable();
            $table->string('supplier')->nullable();
            $table->string('supplier_name')->nullable();
            $table->string('phone_number');
            $table->string('email');
            $table->string('location');
            $table->enum('type', ['Airline', 'Airport','Staff', 'Supplier']);
            $table->timestamps();

            // Foreign keys
            $table->foreign('airline_id')->references('id')->on('airline')->onDelete('cascade');
            $table->foreign('airport_id')->references('id')->on('airports')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telephone_directory');
    }
};
