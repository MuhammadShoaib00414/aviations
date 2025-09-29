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
            $table->foreignId('cpm_message_id')->constrained('cpm_messages')->onDelete('cascade');
        
            $table->string('position')->nullable();      // e.g. 11, 12, 41
            $table->string('uld')->nullable();           // e.g. AKH67112EI
            $table->string('destination')->nullable();   // e.g. LHR
            $table->integer('weight')->nullable();       // e.g. 560
            $table->string('compartment')->nullable();   // e.g. B, BM2
            $table->string('status')->nullable();        // e.g. N, NIL
            $table->string('remarks')->nullable();       // e.g. RLM/1
            $table->boolean('is_bulk')->default(false);  // true if bulk cargo
        
            $table->timestamps();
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
