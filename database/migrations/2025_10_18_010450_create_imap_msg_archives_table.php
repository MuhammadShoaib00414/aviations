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
        Schema::create('imap_msg_archives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('imap_msg_id');
            $table->integer('merge_message_id')->nullable();
            $table->string('message_type');
            $table->unsignedBigInteger('message_no');
            $table->longText('message');
            $table->string('subject')->nullable();
            $table->string('source')->nullable();
            $table->string('attachment')->nullable();
            $table->tinyInteger('is_manual')->nullable();
            $table->string('im_created_at')->nullable();
            $table->string('received_datetime')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imap_msg_archives');
    }
};
