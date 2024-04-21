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
        Schema::create('airports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('openflight_id')->unique(); // Openflight ID
            $table->unsignedBigInteger('airport_type_id')->nullable();
            $table->string('name')->nullable();
            $table->string('city')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->string('icao_code')->nullable();
            $table->string('iata_code')->nullable();
            $table->string('local_code')->nullable();
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->decimal('elevation_ft', 10, 2)->nullable();
            $table->decimal('timezone', 4, 2)->nullable();
            $table->char('dst')->nullable();
            $table->string('tz_database_time_zone')->nullable();
            $table->string('continent')->nullable();
            $table->string('municipality')->nullable();
            $table->boolean('scheduled_service')->default(false);
            $table->unsignedBigInteger('operated')->nullable();
            $table->unsignedBigInteger('handling_airport')->nullable();
            $table->unsignedBigInteger('diversion_airport')->nullable();
            $table->unsignedBigInteger('flight_watch')->nullable();
            $table->string('mhb')->nullable();
            $table->string('email_recipients')->nullable();
            $table->string('email_hub')->nullable();
            $table->string('stop_emails')->nullable();
            $table->enum('status',['Active','Inactive'])->default('Active');
            $table->ipAddress('created_ip')->nullable();
            $table->ipAddress('updated_ip')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('airport_type_id')->references('id')->on('airport_type')->onDelete('set null');
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');
            $table->foreign('region_id')->references('id')->on('regions')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airports');
    }
};
