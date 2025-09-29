<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employee_availability', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->index();
            $table->unsignedBigInteger('airport_id')->nullable()->index();
            $table->unsignedBigInteger('department_id')->nullable()->index();
            $table->date('date')->index();
            $table->unsignedBigInteger('shift_id')->nullable();
            // status: duty | off | leave | holiday | na (not assigned)
            $table->enum('status', ['duty','off','leave','holiday','na'])->default('na');
            // reason for off (if status = off)
            // $table->enum('off_reason', ['cycle','preferred','weekend','holiday','manual'])->nullable();
            $table->string('off_reason')->nullable();
            $table->unsignedTinyInteger('cycle_week')->nullable(); // 1 or 2
            $table->boolean('preferred_match')->default(false);
            $table->boolean('published')->default(false); // finalized/published
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['employee_id','date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('employee_availability');
    }
};