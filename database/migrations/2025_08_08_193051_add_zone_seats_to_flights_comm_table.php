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
        Schema::table('flights_comm', function (Blueprint $table) {
            $table->integer('oa')->nullable()->after('maclaw');
            $table->integer('ob')->nullable()->after('oa');
            $table->integer('oc')->nullable()->after('ob');
            $table->integer('od')->nullable()->after('oc');
        });
    }

    public function down(): void
    {
        Schema::table('flights_comm', function (Blueprint $table) {
            $table->dropColumn(['oa', 'ob', 'oc', 'od']);
        });
    }
};
