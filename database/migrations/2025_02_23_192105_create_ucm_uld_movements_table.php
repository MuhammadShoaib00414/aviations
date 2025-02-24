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
        // Schema::dropIfExists('ucm_uld_movements');
        // exit;
        Schema::create('ucm_uld_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ucm_id')->constrained('ucm_messages')->onDelete('cascade');
            $table->string('uld_number')->nullable();
            $table->string('destination')->nullable();
            $table->string('position')->nullable();
            $table->string('uld_type')->nullable();
            $table->string('uld_serial')->nullable();
            $table->string('airline_code')->nullable();
            $table->timestamps();

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ucm_uld_movements');
    }
};
