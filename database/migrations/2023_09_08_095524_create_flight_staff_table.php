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
        Schema::create('flight_staff', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('staff_roster_id');
            $table->unsignedBigInteger('service_id');
            $table->string('service_type');
            $table->timestamp('sod_updated_at')->nullable();
            $table->unsignedBigInteger('sod_updated_by')->nullable();
            $table->timestamp('planned_report_time');
            $table->timestamp('planned_release_time');
            $table->timestamp('report_time')->nullable();
            $table->timestamp('release_time')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_staff');
    }
};
