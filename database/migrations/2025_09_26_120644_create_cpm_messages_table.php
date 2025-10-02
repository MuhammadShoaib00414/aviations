<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('cpm_messages');
        Schema::dropIfExists('cpm_message_details');

        Schema::enableForeignKeyConstraints();
        Schema::dropIfExists('cpm_message_details');

        Schema::create('cpm_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id');
            $table->string('flight_no');         // e.g. EI352, BA943
            $table->string('day')->nullable();   // e.g. 20
            $table->string('airport')->nullable(); // e.g. EIDEK, GEUPD
            $table->text('special_instructions')->nullable(); // e.g. NOTOC: NO
            $table->timestamps();

            $table->foreign('flight_id')->references('id')->on('flights')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cpm_messages');
    }
};
