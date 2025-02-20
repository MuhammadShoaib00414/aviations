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
        Schema::table('hrm_leaves', function (Blueprint $table) {
            $table->string('leave_attachment')->nullable()->after('total_leave_days');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hrm_leaves', function (Blueprint $table) {
            $table->dropColumn('leave_attachment');
        });
    }
};
