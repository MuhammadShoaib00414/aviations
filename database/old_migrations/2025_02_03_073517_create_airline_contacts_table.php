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
        Schema::create('airline_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name_department')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('email')->nullable();
            $table->foreignId('airport_id')->nullable()->constrained('airports')->onDelete('cascade');
            $table->string('sita')->nullable();
            $table->foreignId('airline_id')->nullable()->constrained('airline')->onDelete('cascade');
            $table->timestamps(); 
                  
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airline_contacts');
    }
};
