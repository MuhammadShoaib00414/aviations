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
        Schema::create('cpm_message_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cpm_messages_id');
            $table->string('container_code')->nullable();
            $table->string('container_number')->nullable();
            $table->string('destination_code')->nullable();
            $table->string('weight')->nullable();
            $table->string('uld_type')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('airline_code')->nullable();
            $table->string('special_handling_code')->nullable();
            
            
            $table->timestamps();
    
          
            // Foreign key constraint
            $table->foreign('cpm_messages_id')->references('id')->on('cpm_messages')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cpm_message_details');
    }
};
