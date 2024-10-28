<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAirlineCabinsTable extends Migration
{
    public function up()
    {
        Schema::create('airline_cabins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('airline_setting_id'); // Foreign key to airline_settings
            $table->string('cabin_type'); // E.g., 'First Class', 'Business Class'
            $table->string('category')->nullable(); // E.g., 'Long Haul', 'Short Haul'
            $table->string('symbol')->nullable(); // Cabin symbol, if any
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('airline_setting_id')->references('id')->on('airlines_settings')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('airline_cabins');
    }
}

