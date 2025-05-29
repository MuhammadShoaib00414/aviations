<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('flight_positions');

        Schema::create('flight_positions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id');
            $table->string('fr24_id')->nullable();
            $table->string('label')->nullable();
            $table->enum('type', ['live', 'scheduled', 'historical'])->default('live');
            $table->string('match')->nullable();
            $table->decimal('lat', 10, 6)->nullable();
            $table->decimal('lon', 10, 6)->nullable();
            $table->string('schd_from')->nullable();
            $table->string('schd_to')->nullable();
            $table->string('ac_type')->nullable();
            $table->string('route')->nullable();
            $table->string('logo')->nullable();
            $table->string('reg')->nullable();
            $table->string('callsign')->nullable();
            $table->string('flight')->nullable();
            $table->string('operator')->nullable();
            $table->unsignedInteger('operator_id')->nullable();
            $table->timestamp('last_updated_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flight_positions');
    }
};