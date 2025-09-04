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
            $table->enum('reporting_type', ['by_sla', 'all_slas', 'by_default'])->default('by_default')->change();
            $table->enum('release_type', ['by_sla', 'all_slas', 'by_default'])->default('by_default')->change();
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
