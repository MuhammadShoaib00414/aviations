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
        Schema::table('delay_code_groups', function (Blueprint $table) {
            $table->renameColumn('group', 'group_name');
        });
    }

    public function down()
    {
        Schema::table('delay_code_groups', function (Blueprint $table) {
            $table->renameColumn('group_name', 'group');
        });
    }
};
