<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('settings_templates', function (Blueprint $table) {
            $table->id();
            $table->string('template_name');
            $table->unsignedBigInteger('role_id');
            $table->json('template_sections')->nullable();
            $table->integer('logout_time')->nullable();
            $table->timestamps();
    
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings_templates');
    }
};
