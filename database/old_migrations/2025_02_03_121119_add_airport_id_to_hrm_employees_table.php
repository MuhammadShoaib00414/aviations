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
            Schema::table('hrm_employees', function (Blueprint $table) {
                $table->unsignedBigInteger('airport_id')->nullable()->after('id');
                $table->foreign('airport_id')->references('id')->on('airports')->onDelete('set null');
            });
        }
    
        public function down()
        {
            Schema::table('hrm_employees', function (Blueprint $table) {
                $table->dropForeign(['airport_id']);
                $table->dropColumn('airport_id');
            });
        }
};
