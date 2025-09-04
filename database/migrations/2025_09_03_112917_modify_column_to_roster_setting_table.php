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
        // Schema::table('roster_setting', function (Blueprint $table) {
        //     $table->enum('release_time_variance', ['start_of_sla', 'start_of_duty'])->nullable()->after('start_of_duty_time');
        //     $table->integer('release_start_of_duty_time')->nullable()->after('release_time_variance');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roster_setting', function (Blueprint $table) {
            //
        });
    }
};
