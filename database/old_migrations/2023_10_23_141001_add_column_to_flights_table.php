<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            if (!Schema::hasColumn('flights', 'flight_day')) {
                $table->string('flight_day')->nullable()->after('flight_info');
            }

            if(!Schema::hasColumn('flights', 'etot')) {
                $table->timestamp('etot')->nullable()->after('abn');
            }

            if(!Schema::hasColumn('flights', 'crew')) {
                $table->string('crew')->nullable()->after('cmp_5_wt');
            }

            if(!Schema::hasColumn('flights', 'deadhead_crew')) {
                $table->string('deadhead_crew')->nullable()->after('crew');
            }

            if(!Schema::hasColumn('flights', 'cargo_in_cabin')) {
                $table->string('cargo_in_cabin')->nullable()->after('deadhead_crew');
            }

            if(!Schema::hasColumn('flights', 'mail_pcs')) {
                $table->string('mail_pcs')->nullable()->after('mail');
            }

            if(!Schema::hasColumn('flights', 'fuel')) {
                $table->string('fuel')->nullable()->after('mail_pcs');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            //
        });
    }
};
