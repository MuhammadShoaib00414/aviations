<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFromToDateTimeColumnsToHrmEmployeeNotAvailabilityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hrm_employee_not_availability', function (Blueprint $table) {
            $table->date('from_date_time')->nullable()->after('to');
            $table->date('to_date_time')->nullable()->after('from_date_time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hrm_employee_not_availability', function (Blueprint $table) {
            $table->dropColumn(['from_date_time', 'to_date_time']);
        });
    }
}
