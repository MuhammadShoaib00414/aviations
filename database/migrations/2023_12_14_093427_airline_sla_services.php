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
        Schema::create('airline_sla_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('airline_sla_id')->nullable();
            $table->foreign('airline_sla_id')->references('id')->on('airline_sla')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('abbr')->nullable();
            $table->unsignedBigInteger('position')->nullable();
            $table->boolean('enabled')->nullable();
            $table->date('effective_from')->nullable(); 
            $table->date('effective_to')->nullable(); 
            $table->unsignedBigInteger('include_all_stations')->nullable();
            $table->unsignedBigInteger('turnaround_service')->nullable();
            $table->unsignedBigInteger('turn_staff_req')->nullable();
            $table->unsignedBigInteger('turn_staff_min')->nullable();
            $table->time('turn_report_time')->nullable();
            $table->boolean('turn_report_time_check')->nullable()->default(0);
            $table->time('turn_release_time')->nullable();
            $table->boolean('turn_release_time_check')->nullable()->default(0);
            $table->unsignedBigInteger('departure_service')->nullable();
            $table->unsignedBigInteger('dep_staff_req')->nullable();
            $table->unsignedBigInteger('dep_staff_min')->nullable();
            $table->time('dep_report_time')->nullable();
            $table->boolean('dep_report_time_check')->nullable()->default(0);
            $table->time('dep_release_time')->nullable();
            $table->boolean('dep_release_time_check')->nullable()->default(0);
            $table->unsignedBigInteger('arrival_service')->nullable();
            $table->unsignedBigInteger('arr_staff_req')->nullable();
            $table->integer('arr_staff_min')->nullable();
            $table->time('arr_report_time')->nullable();
            $table->boolean('arr_report_time_check')->nullable()->default(0);
            $table->time('arr_release_time')->nullable();
            $table->boolean('arr_release_time_check')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airline_sla_services');
    }
};
