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
        Schema::table('roster_setting', function (Blueprint $table) {
            $table->integer('mandatory_days_off')->nullable()->after('terminal_setting');
            $table->enum('auto_day_off_type', ['alternative', 'default'])->default('default')->after('mandatory_days_off');
            $table->string('alternative_days')->nullable()->after('auto_day_off_type');
            $table->integer('default_days')->nullable()->after('alternative_days');
        });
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
