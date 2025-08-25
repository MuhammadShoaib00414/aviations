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
        Schema::create('lir_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flight_id')->constrained('flights')->onDelete('cascade');
            $table->string('from')->nullable();
            $table->string('to')->nullable();
            $table->string('flight_no')->nullable();
            $table->string('aircraft_reg')->nullable();
            $table->string('aircraft_type')->nullable();
            $table->date('date')->nullable();
            $table->time('time')->nullable();
            $table->integer('cargo')->default(0);
            $table->integer('mail')->default(0);
            $table->integer('courier')->default(0);
            $table->integer('military')->default(0);
            $table->integer('baggage')->default(0);
            $table->boolean('dangerous_goods')->default(false);
            $table->text('special_instructions')->nullable();
            $table->string('prepared_by')->nullable();
            $table->string('phone')->nullable();
            $table->string('licence')->nullable();
            $table->timestamps();
            
            // Add indexes for better performance
            $table->index(['flight_no', 'date']);
            $table->index('aircraft_reg');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lir_messages');
    }
};
