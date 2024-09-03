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
        Schema::create('rosters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('airport_id');
            $table->string('from');
            $table->string('to');
            $table->json('airline_id')->nullable();

            $table->integer('max_hours')->nullable();
            $table->integer('min_hours')->nullable();
            $table->integer('min_res_time')->nullable();
            $table->boolean('airport_license')->default(0);
            $table->boolean('airline_license')->default(0);

            $table->string('type')->nullable(); // Assuming 'type' will be a string. Adjust as necessary.
            $table->boolean('status')->default(0); // 0 means draft, 1 means published.
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rosters');
    }
};
