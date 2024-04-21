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
        Schema::create('airline', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('alias')->nullable();
            $table->string('iata')->nullable();
            $table->string('icao')->nullable();
            $table->string('callsign')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->string('operator')->nullable();
            $table->unsignedBigInteger('handling_airline')->nullable();
            $table->unsignedBigInteger('delay_tolerance')->nullable();
            $table->string('picture')->nullable();;
            $table->string('thumb')->nullable();;
            $table->dateTime('founded')->nullable();;
            $table->dateTime('commenced')->nullable();
            $table->string('operating_bases')->nullable();
            $table->string('hubs')->nullable();;
            $table->string('secondary_hubs')->nullable();
            $table->string('ffp')->nullable();;
            $table->unsignedBigInteger('fleet_size')->nullable();
            $table->unsignedBigInteger('destinations')->nullable();
            $table->string('slogan')->nullable();
            $table->string('parent_company')->nullable();;
            $table->string('headquarters')->nullable();
            $table->string('key_people')->nullable();
            $table->integer('employees')->nullable();
            $table->string('website')->nullable();
            $table->string('focus_cities')->nullable();
            $table->string('alliance')->nullable();
            $table->string('subsidiaries')->nullable();
            $table->enum('active', ['Y', 'N'])->default('Y');
            $table->ipAddress('created_ip')->nullable();
            $table->ipAddress('updated_ip')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airline');
    }
};
