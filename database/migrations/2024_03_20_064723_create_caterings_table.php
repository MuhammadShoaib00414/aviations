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
        Schema::create('caterings', function (Blueprint $table) {
            $table->id();
            $table->integer('flight_id')->nullable();
            $table->string('catering_f')->nullable();
            $table->string('catering_c')->nullable();
            $table->string('catering_w')->nullable();
            $table->string('catering_y')->nullable();
            $table->string('catering_inf')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caterings');
    }
};
