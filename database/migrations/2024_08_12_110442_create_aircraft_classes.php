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
        Schema::create('aircraft_classes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('aircraft_id')->unsigned();
            $table->foreign('aircraft_id')->references('id')->on('aircraft')->onDelete('cascade');
            $table->string('class_type')->nullable();
            $table->string('capacity')->nullable();
            $table->string('row_starts')->nullable();
            $table->string('row_end')->nullable();
            $table->text('seat_letters')->nullable();
            $table->string('empty_rows')->nullable();
            $table->string('empty_seats')->nullable();
            $table->string('extra_space')->nullable();
            $table->boolean('flexi_config')->default(false);
            $table->integer('number_decks')->nullable();
            $table->boolean('set_aircraft_default')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft_classes');
    }
};
