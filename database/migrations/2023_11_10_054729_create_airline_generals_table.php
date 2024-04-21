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
        Schema::create('airline_generals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('airline_id')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->string('founded')->nullable();
            $table->string('commenced')->nullable();
            $table->string('hubs')->nullable();
            $table->string('frequent_flyer')->nullable();
            $table->string('fleet_size')->nullable();
            $table->string('destinations')->nullable();
            $table->string('slogans')->nullable();
            $table->string('parent_company')->nullable();
            $table->string('key_people')->nullable();
            $table->string('headquarters')->nullable();
            $table->string('employees')->nullable();
            $table->string('websites')->nullable();
            $table->string('operation_base')->nullable();
            $table->integer('phone_no')->nullable();
            $table->string('email')->nullable();
            $table->string('sita')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('airline_id')->references('id')->on('airline')->onDelete('cascade');
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generals');
    }
};
