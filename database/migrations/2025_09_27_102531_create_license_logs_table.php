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
        Schema::create('license_logs', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable(); // Date
            $table->string('employee_name')->nullable(); // Employee Name
            $table->date('dob')->nullable(); // D.O.B
            $table->string('license')->nullable(); // License
            $table->string('attachment')->nullable(); // Attachment (file path)
            $table->date('issue_date')->nullable(); // Issue Date
            $table->date('expiry_date')->nullable(); // Expiry Date
            $table->string('type')->nullable(); // Type
            $table->string('status')->nullable(); // Status
            $table->text('reason')->nullable(); // Reason
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('license_logs');
    }
};
