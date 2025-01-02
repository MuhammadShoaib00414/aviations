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
        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade'); 
            $table->string('attachmentD')->nullable(); // Path to uploaded attachment
            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('cascade');
            $table->foreignId('position_id')->nullable()->constrained('positions')->onDelete('cascade');    // Links to positions table
            $table->foreignId('staff_id')->nullable()->constrained('hrm_employees')->onDelete('cascade'); // Refers to the staff
            $table->string('attachmentE')->nullable(); // Path to uploaded attachment
            $table->foreignId('employee_id')->nullable()->constrained('hrm_employees')->onDelete('cascade'); // Refers to the employee
            $table->foreignId('emp_department_id')->nullable()->constrained('departments')->onDelete('cascade');
            $table->foreignId('emp_position_id')->nullable()->constrained('positions')->onDelete('cascade');  
            $table->date('assigning_date')->nullable();
            $table->date('review_date')->nullable();
            $table->string('usage_purpose')->nullable();
            $table->string('assigned_by')->nullable();
            $table->boolean('is_assigned')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_assignments');
    }
};
