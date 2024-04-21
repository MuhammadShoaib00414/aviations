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
        Schema::create('dsr', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id')->nullable();
            $table->bigInteger('flt_no')->nullable();
            $table->date('doi')->nullable();
            $table->date('date')->nullable();
            $table->string('pax_name')->nullable();
            $table->string('currency')->nullable();
            $table->bigInteger('amount')->nullable();
            $table->bigInteger('pnr')->nullable();
            $table->string('fop')->nullable();
            $table->string('service_type')->nullable();

            $table->foreign('flight_id')->references('id')->on('flights')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dsr');
    }
};
