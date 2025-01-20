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
        Schema::table('pts', function (Blueprint $table) {
            //
            $table->time('first_bag_offloaded')->nullable()->after('last_bag_loaded');
            $table->time('last_bag_offloaded')->nullable()->after('first_bag_offloaded');
            $table->time('catering_start')->nullable()->after('last_bag_offloaded');
            $table->time('catering_end')->nullable()->after('catering_start');
            $table->time('first_bag_baggage_belt')->nullable()->after('catering_end');
            $table->time('last_bag_baggage_belt')->nullable()->after('first_bag_baggage_belt');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pts', function (Blueprint $table) {
            //
            $table->dropColumn('first_bag_offloaded');
            $table->dropColumn('last_bag_offloaded');
            $table->dropColumn('catering_start');
            $table->dropColumn('catering_end');
            $table->dropColumn('first_bag_baggage_belt');
            $table->dropColumn('last_bag_baggage_belt');

        });
    }
};
