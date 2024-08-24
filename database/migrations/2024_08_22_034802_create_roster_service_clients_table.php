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
        Schema::create('roster_service_employee', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('roster_id');
            $table->unsignedBigInteger('roster_service_id');
            $table->unsignedBigInteger('employee_id');
            // Improved column names
            $table->integer('time_id')->nullable();
            $table->dateTime('date')->nullable();
            $table->dateTime('time_in')->nullable();
            $table->dateTime('time_out')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('user_ip', 50)->nullable();
            $table->dateTime('entry_time')->nullable();
            $table->integer('last_modified_by_id')->nullable();
            $table->integer('branch_id')->nullable();
            $table->integer('shift_id')->nullable();
            $table->integer('secondary_shift_id')->nullable();
            $table->boolean('is_active')->nullable();
            $table->dateTime('time_in_date')->nullable();
            $table->dateTime('time_out_date')->nullable();
            $table->dateTime('late_time')->nullable();
            $table->timestamps();
            // Foreign keys
            $table->foreign('roster_id')->references('id')->on('rosters')->onDelete('cascade');
            $table->foreign('roster_service_id')->references('id')->on('roster_services')->onDelete('cascade');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roster_service_clients');
    }
};
