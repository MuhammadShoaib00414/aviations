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
        Schema::create('asset_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade'); // Foreign key to assets table
            $table->foreignId('employee_return_to')->constrained('hrm_employees')->onDelete('cascade');
            $table->string('returned_from'); // Department or position returning the asset
            $table->string('attachment')->nullable(); // Path to uploaded attachment
            $table->foreignId('department_return_to')->constrained('departments')->onDelete('cascade');
            $table->foreignId('position_return_to')->constrained('positions')->onDelete('cascade');
            $table->date('return_date');
            $table->text('reason_of_return')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_returns');
    }
};
