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
        Schema::create('license_approval_email_notifis', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type');
            $table->text('email_addresses');
            $table->integer('reminder_period'); 
            $table->boolean('daily_reminder')->default(false);
            $table->boolean('disabled')->default(false);
            $table->text('notes')->nullable();
            $table->string('email_subject')->nullable();
            $table->string('cc')->nullable();
            $table->string('bcc')->nullable(); 
            $table->text('email_body')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('license_approval_email_notifis');
    }
};
