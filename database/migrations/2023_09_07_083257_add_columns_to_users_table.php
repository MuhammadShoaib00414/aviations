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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('gender', ['male', 'female'])->nullable()->after('email');
            $table->date('dob')->nullable()->after('gender');
            $table->date('doj')->nullable()->after('dob');
            $table->unsignedBigInteger('location_id')->nullable()->after('doj');
            $table->string('work_type')->nullable()->after('location_id');
            $table->enum('designated_approver', ['Yes', 'No'])->nullable()->after('work_type');
            $table->enum('contractor', ['Yes', 'No'])->nullable()->after('designated_approver');
            $table->string('department')->nullable()->after('contractor');
            $table->string('position')->nullable()->after('department');
            $table->string('phone')->nullable()->after('position');
            $table->string('mobile_personal')->nullable()->after('phone');
            $table->string('mobile_company')->nullable()->after('mobile_personal');
            $table->string('tax_code')->nullable()->after('mobile_company');
            $table->string('passport_no')->nullable()->after('tax_code');
            $table->date('passport_doi')->nullable()->after('passport_no');
            $table->date('passport_dex')->nullable()->after('passport_doi');
            $table->string('staff_no')->nullable()->after('passport_dex');
            $table->string('id_card_no')->nullable()->after('staff_no');
            $table->string('cost_center')->nullable()->after('id_card_no');
            $table->string('nationality')->nullable()->after('cost_center');
            $table->string('place_of_birth')->nullable()->after('nationality');
            $table->text('address')->nullable()->after('place_of_birth');
            $table->string('city')->nullable()->after('address');
            $table->date('date_of_termination')->nullable()->after('city');
            $table->string('reason_of_termination')->nullable()->after('date_of_termination');
            $table->string('min_hours')->nullable()->after('reason_of_termination');
            $table->string('max_hours')->nullable()->after('min_hours');
            $table->string('salary_h')->nullable()->after('max_hours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
