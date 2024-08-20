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
        Schema::create('airline_sla_service_configs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('airline_sla_service_id')->index();
            $table->unsignedBigInteger('aircraft_type_id')->index()->nullable();
            $table->string('body_type')->nullable();
            $table->integer('passengers')->nullable();
            $table->integer('staff_required')->nullable();
            $table->integer('staff_minimum')->nullable();
            $table->enum('type', ['A/C Type', 'Body Type','Booked Load'])->nullable();
            $table->unsignedBigInteger('created_by_id')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airline_sla_service_configs');
    }
};
