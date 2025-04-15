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

            // Additional flight data
            $table->string('hex_id')->nullable();
            $table->string('callsign')->nullable();
            $table->string('registration')->nullable();
            $table->string('type')->nullable();
            $table->string('squawk')->nullable();
            $table->integer('altitude')->nullable(); // Alt. (ft)
            $table->integer('speed')->nullable(); // Spd. (kt)
            $table->integer('vertical_rate')->nullable(); // V. Rate(ft/min)
            $table->float('distance', 8, 2)->nullable(); // Dist. (nmi)
            $table->integer('track')->nullable();
            $table->integer('messages')->nullable();
            $table->string('seen')->nullable(); // this could also be timestamp if time format
            $table->decimal('rssi', 6, 2)->nullable(); // Received Signal Strength Indicator

            $table->decimal('lat', 10, 6); // latitude
            $table->decimal('long', 10, 6); // longitude

            $table->string('source')->nullable();
            $table->boolean('mil')->default(false);
            $table->integer('wind_direction')->nullable(); // Wind D.
            $table->integer('wind_speed')->nullable(); // Wind (kt)

            $table->timestamp('last_updated_date')->nullable();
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