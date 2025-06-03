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
            if (!Schema::hasColumn('flights', 'pr_std')) {
                $table->timestamp('pr_std')->after('scheduled_departure_time')->nullable();
            }
            if (!Schema::hasColumn('flights', 'pr_sta')) {
                $table->timestamp('pr_sta')->after('scheduled_arrival_time')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            if (Schema::hasColumn('flights', 'pr_std')) {
                $table->dropColumn('pr_std');
            }
            if (Schema::hasColumn('flights', 'pr_sta')) {
                $table->dropColumn('pr_sta');
            }
        });
    }
};
