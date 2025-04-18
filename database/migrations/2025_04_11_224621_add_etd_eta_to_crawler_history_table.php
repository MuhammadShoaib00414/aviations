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
        Schema::table('crawler_history', function (Blueprint $table) {
            if (!Schema::hasColumn('crawler_history', 'etd')) {
                $table->dateTime('etd')->after('old_ata')->nullable();
            }
            if (!Schema::hasColumn('crawler_history', 'old_etd')) {
                $table->dateTime('old_etd')->after('etd')->nullable();
            }
            if (!Schema::hasColumn('crawler_history', 'eta')) {
                $table->dateTime('eta')->after('old_etd')->nullable();
            }
            if (!Schema::hasColumn('crawler_history', 'old_eta')) {
                $table->dateTime('old_eta')->after('eta')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crawler_history', function (Blueprint $table) {
            $table->dropColumn('etd');
            $table->dropColumn('old_etd');
            $table->dropColumn('eta');
            $table->dropColumn('old_eta');
        });
    }
};
