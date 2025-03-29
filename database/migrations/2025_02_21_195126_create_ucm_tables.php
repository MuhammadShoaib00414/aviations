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
        // Create the UCM Messages table
        Schema::create('ucm_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id');
            $table->string('flight_number')->nullable();         
            $table->string('flight_name')->nullable();       
            $table->string('flight_date')->nullable();     
            $table->string('flight_code')->nullable();    
            $table->string('airport_name')->nullable();    

            $table->timestamps();
        });

      

        // Create the database view  - this is currently not created as it is not clear what the issue is
    }

    public function down(): void
    {
        // Drop tables
      
        Schema::dropIfExists('ucm_messages');
    }
};
