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
        Schema::create('imap_msgs', function (Blueprint $table) {
            $table->id();
            $table->string('message_type');
            $table->unsignedBigInteger('message_no');
            $table->text('message');
            $table->string('subject');
            $table->string('source');
            $table->string('attachment');
            $table->timestamp('received_datetime');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imap_msgs');
    }
};
