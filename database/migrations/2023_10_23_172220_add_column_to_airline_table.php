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
        Schema::table('airline', function (Blueprint $table) {
            if (!Schema::hasColumn('airlines', 'spvr')) {
                $table->boolean('spvr')->default(false)->after('callsign');
            }
            if (!Schema::hasColumn('airlines', 'ckin')) {
                $table->boolean('ckin')->default(false)->after('spvr');
            }
            if (!Schema::hasColumn('airlines', 'tktg')) {
                $table->boolean('tktg')->default(false)->after('ckin');
            }
            if (!Schema::hasColumn('airlines', 'gate')) {
                $table->boolean('gate')->default(false)->after('tktg');
            }
            if (!Schema::hasColumn('airlines', 'spvr_ii')) {
                $table->boolean('spvr_ii')->default(false)->after('gate');
            }
            if (!Schema::hasColumn('airlines', 'secg')) {
                $table->boolean('secg')->default(false)->after('spvr_ii');
            }
            if (!Schema::hasColumn('airlines', 'lofo')) {
                $table->boolean('lofo')->default(false)->after('secg');
            }
            if (!Schema::hasColumn('airlines', 'secs')) {
                $table->boolean('secs')->default(false)->after('lofo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('airline', function (Blueprint $table) {
            //
        });
    }
};
