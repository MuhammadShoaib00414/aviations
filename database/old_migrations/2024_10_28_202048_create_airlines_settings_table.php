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
        Schema::create('airlines_settings', function (Blueprint $table) {
            $table->id(); // equivalent to bigIncrements('id')
            $table->integer('airline_id')->unsigned();
            $table->string('airport_id', 255)->nullable();
            $table->string('flight_auto_created_by', 255)->nullable();
            $table->string('delay_tol', 255)->nullable();
            $table->string('flight_numbers', 255)->nullable();
            $table->string('delay_codes', 255)->nullable();
            $table->string('airline_operations_type', 50)->nullable();
            $table->string('flight_auto_created_by', 255)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airlines_settings');
    }
};
