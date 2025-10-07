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
        Schema::create('import_flight_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('import_flight_schedule_id')->nullable();
            $table->unsignedBigInteger('flight_id')->nullable();
            $table->longText('history')->nullable();
            $table->enum('status',['create','update','missing'])->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_flight_histories');
    }
};
