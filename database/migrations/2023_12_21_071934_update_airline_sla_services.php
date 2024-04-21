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
        Schema::table('airline_sla_services', function (Blueprint $table) {
            $table->unsignedBigInteger('airline_sla_id')->nullable();
            $table->foreign('airline_sla_id')->references('id')->on('airline_sla')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('airline_sla_services', function (Blueprint $table) {
            //
        });
    }
};
