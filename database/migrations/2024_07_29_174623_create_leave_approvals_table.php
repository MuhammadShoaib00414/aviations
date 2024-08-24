<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('leave_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('leave_id');
            $table->unsignedBigInteger('leave_approved_by');
            $table->unsignedBigInteger('final_approver');
            $table->unsignedBigInteger('leave_override');
            $table->string('level');
            $table->string('status');
            $table->timestamps();
            $table->softDeletes();


            // Adding foreign keys if applicable
            // $table->foreign('leave_id')->references('id')->on('hrm_leaves')->onDelete('cascade');
            // $table->foreign('approval_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leave_approvals');
    }
};
