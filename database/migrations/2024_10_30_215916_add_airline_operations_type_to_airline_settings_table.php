<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('airlines_settings', function (Blueprint $table) {
            $table->string('airline_operations_type', 50)->nullable()->after('delay_codes');
        });
    }

    public function down()
    {
        Schema::table('airlines_settings', function (Blueprint $table) {
            $table->dropColumn('airline_operations_type');
        });
    }
};
