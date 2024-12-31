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
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->string('equipment_id'); 

            // Asset Identification
            $table->string('equipment_type');
            $table->string('equipment_name');
            $table->string('company_name');
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('qr_code')->nullable();
            $table->date('purchase_date')->nullable();
            $table->date('warranty_date')->nullable();
            $table->foreignId('authorised_by')->nullable()->constrained('hrm_employees')->onDelete('set null');

            // Select Staff
            $table->foreignId('order_by')->nullable()->constrained('hrm_employees')->onDelete('set null');
            $table->foreignId('receive_by')->nullable()->constrained('hrm_employees')->onDelete('set null');

            // Specifications
            $table->string('year_of_manufacture')->nullable();
            $table->text('details')->nullable();
            $table->string('fuel_type')->nullable();
            $table->string('operational_use')->nullable();

            // Financial Details
            $table->decimal('purchase_cost', 15, 2)->nullable();
            $table->decimal('current_value', 15, 2)->nullable();
            $table->string('asset_life_span')->nullable(); // Life span in years

            $table->string('equipment_status')->nullable();           


            $table->timestamps(); // Created at and updated at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
