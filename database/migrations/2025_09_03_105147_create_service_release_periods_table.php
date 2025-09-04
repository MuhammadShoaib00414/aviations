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
        // Schema::create('service_release_periods', function (Blueprint $table) {
        //     $table->id();
        //     $table->unsignedBigInteger('roster_setting_id');
        //     $table->unsignedBigInteger('airport_id');
        //     $table->unsignedBigInteger('sla_id')->nullable();
        //     $table->integer('sla_time')->nullable();
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_release_periods');
    }
};
