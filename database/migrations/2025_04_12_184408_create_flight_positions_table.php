<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('flight_positions', function (Blueprint $table) {
            $table->id(); // id
            $table->unsignedBigInteger('flight_id'); // flight_id
            $table->decimal('lat', 10, 6); // latitude
            $table->decimal('long', 10, 6); // longitude
            $table->timestamp('last_updated_date')->nullable(); // last_updated_date
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_positions');
    }
};