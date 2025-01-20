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
        Schema::table('t_r_c_s', function (Blueprint $table) {
            //
            $table->time('before_arrival')->nullable()->after('baggage_belt');
            $table->time('before_departure')->nullable();
            $table->time('after_departure')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_r_c_s', function (Blueprint $table) {
            //
            $table->dropColumn('before_arrival');
            $table->dropColumn('before_departure');
            $table->dropColumn('after_departure');
        });
    }
};
