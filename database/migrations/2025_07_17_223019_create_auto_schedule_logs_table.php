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
        Schema::create('auto_schedule_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('created_by')->nullable();
            $table->text('schedule')->nullable();
            $table->text('project_create_id')->nullable();
            $table->text('project_update_id')->nullable();
            $table->string('response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auto_schedule_logs');
    }
};
