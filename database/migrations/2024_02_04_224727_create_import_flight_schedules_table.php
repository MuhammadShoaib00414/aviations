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
        Schema::create('import_flight_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('airline_id')->index();
            $table->string('template_name')->nullable();
            $table->string('time_zone');
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->string('file_type')->nullable();
            $table->integer('remove_airport_id')->nullable();
            $table->integer('total_flights')->nullable();
            $table->string('file_path')->nullable();
            $table->enum('status', ['Pending', 'Approved'])->default('Pending');
            $table->unsignedBigInteger('created_by_id')->index();
            $table->unsignedBigInteger('updated_by_id')->index()->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_flight_schedules');
    }
};
