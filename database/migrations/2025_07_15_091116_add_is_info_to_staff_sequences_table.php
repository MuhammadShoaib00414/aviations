<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('staff_sequences', function (Blueprint $table) {
        $table->boolean('is_info')->default(false)->after('is_travel'); // adjust "after" as needed
    });
}

public function down()
{
    Schema::table('staff_sequences', function (Blueprint $table) {
        $table->dropColumn('is_info');
    });
}
};
