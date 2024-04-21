<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDelayCodeTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('delay_code', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('delay_code_group_id')->nullable();
            $table->string('group_local')->nullable();
            $table->unsignedBigInteger('airline')->nullable();
            $table->string('numeric_code')->nullable(); 
            $table->string('alpha_code')->nullable();   
            $table->unsignedBigInteger('email_notification_group')->nullable();
            $table->string('description')->nullable();
            $table->string('description_local')->nullable();
            $table->string('explanation')->nullable();
            $table->string('explanation_local')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('delay_code_group_id')->references('id')->on('delay_code_groups')->onDelete('set null');
            $table->foreign('airline')->references('id')->on('airline')->onDelete('set null');
            $table->foreign('email_notification_group')->references('id')->on('email_notification_group')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delay_code');
    }
}
