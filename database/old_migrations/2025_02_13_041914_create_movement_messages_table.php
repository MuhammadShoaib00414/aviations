<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;



return new class extends Migration {
    public function up(): void
    {
        Schema::create('movement_messages', function (Blueprint $table) {
            $table->id();
            $table->integer('flight_id'); // Flight ID from parsed data
            $table->string('message_type')->nullable();
            $table->string('flight_number')->nullable();
            $table->string('flight_date')->nullable();
            $table->string('aircraft_reg')->nullable();
            $table->string('station')->nullable();
            $table->string('arrival_time')->nullable();
            $table->string('departure_time')->nullable();
            $table->string('estimated_arrival')->nullable();
            $table->string('arrival_airport')->nullable();
            $table->string('delay_code')->nullable();
            $table->string('delay_time')->nullable();
            $table->integer('passenger_count')->nullable();
            $table->text('special_instructions')->nullable();
            $table->text('emails')->nullable(); // Emails from QU messages
            
            $table->timestamps();
            $table->softDeletes('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movement_messages');
    }


};


