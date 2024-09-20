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
        Schema::table('roster_service_employee', function (Blueprint $table) {
            // Adding new columns after 'date'
            // $table->string('actual_time_in')->nullable()->after('date');
            // $table->string('actual_time_out')->nullable()->after('actual_time_in');
            // $table->text('remark')->nullable()->after('actual_time_out');
            $table->string('sla_time_in')->nullable()->after('remark');
            $table->string('sla_time_out')->nullable()->after('sla_time_in');
            $table->string('dep_service')->nullable()->after('sla_time_out');
            $table->string('arr_service')->nullable()->after('dep_service');
            $table->string('turn_around_service')->nullable()->after('arr_service');
        });
    }

    public function down()
    {
        Schema::table('roster_service_employee', function (Blueprint $table) {
            // Dropping the columns if rollback is needed
            $table->dropColumn('actual_time_in');
            $table->dropColumn('actual_time_out');
            $table->dropColumn('remark');
            $table->dropColumn('sla_time_in');
            $table->dropColumn('sla_time_out');
            $table->dropColumn('dep_service');
            $table->dropColumn('arr_service');
        });
    }
};
