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
        Schema::table('flights', function (Blueprint $table) {
            if (!Schema::hasColumn('flights', 'std_offset')) {
                $table->string('std_offset',50)->after('pr_std')->nullable();
            }
            if (!Schema::hasColumn('flights', 'sta_offset')) {
                $table->string('sta_offset',50)->after('pr_sta')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            if (Schema::hasColumn('flights', 'std_offset')) {
                $table->dropColumn('std_offset');
            }
            if (Schema::hasColumn('flights', 'sta_offset')) {
                $table->dropColumn('sta_offset');
            }
        });
    }
};
