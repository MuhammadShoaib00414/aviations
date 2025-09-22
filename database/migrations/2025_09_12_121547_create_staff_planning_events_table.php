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
        Schema::create('staff_planning_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('row')->nullable();
            $table->unsignedBigInteger('airport_id')->nullable();
            $table->date('date')->nullable();
            
            $table->string('abbr', 50)->nullable();   // short code like "BR" / "TG"
            $table->string('type', 50)->nullable();   // break / terminal/grace / etc

            $table->dateTime('sla_time_in')->nullable();
            $table->dateTime('sla_time_out')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_planning_events');
    }
};
