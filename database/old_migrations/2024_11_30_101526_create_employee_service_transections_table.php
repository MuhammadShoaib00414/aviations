<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeServiceTransectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_service_transections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('employee_id');
            $table->date('date');
            $table->boolean('is_off')->default(0);
            $table->boolean('is_leave')->default(0);
            $table->boolean('is_not_available')->default(0);
            $table->boolean('is_partially_available')->default(0);
            $table->json('partially_available')->nullable();
            $table->timestamps();
        
            // Add foreign key constraint if needed
            $table->foreign('employee_id')->references('id')->on('hrm_employees')->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_service_transections');
    }
}
