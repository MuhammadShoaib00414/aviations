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
        Schema::create('lir_compartments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lir_id');
            $table->string('compartment_no')->nullable();
            $table->enum('position', ['FWD', 'AFT', 'BLK'])->nullable();
            $table->decimal('max_weight', 10, 2)->nullable();
            $table->string('uld_code')->nullable();
            $table->string('onload_airport')->nullable();
            $table->string('cargo_type')->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            $table->integer('pieces')->nullable();
            $table->timestamps();
            
            // Add foreign key constraint
            $table->foreign('lir_id')->references('id')->on('lir_messages')->onDelete('cascade');
            
            // Add indexes for better performance
            $table->index('lir_id');
            $table->index('compartment_no');
            $table->index('uld_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lir_compartments');
    }
};
