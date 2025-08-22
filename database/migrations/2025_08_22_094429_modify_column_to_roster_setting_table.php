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
            $table->unsignedBigInteger('airport_id')->nullable()->after('id');
            $table->string('single_line_services')->nullable()->after('exclude_services');
            $table->string('assigned_services')->nullable()->after('single_line_services');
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
