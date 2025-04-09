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
        Schema::table('aircraft_types', function (Blueprint $table) {
            //
            $table->string('type')->nullable();
            $table->string('acars')->nullable()->after('type');
            $table->string('adsb')->nullable()->after('acars');
            $table->string('built')->nullable()->after('adsb');
            $table->string('wtc')->nullable()->after('built');
            $table->string('approach_category')->nullable()->after('wtc');
            $table->string('A/C Class')->nullable()->after('approach_category');
            $table->string('A/C Model')->nullable()->after('A/C Class');
            $table->string('A/C Technical')->nullable()->after('A/C Model');
            $table->string('cabin_configuration')->nullable()->after('A/C Technical');
            $table->string('date_registered')->nullable()->after('cabin_configuration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft_types', function (Blueprint $table) {
            //
            $table->dropColumn('acars');
            $table->dropColumn('adsb');
            $table->dropColumn('built');
            $table->dropColumn('wtc');
            $table->dropColumn('approach_category');
            $table->dropColumn('A/C Class');
            $table->dropColumn('A/C Model');
            $table->dropColumn('A/C Technical');
            $table->dropColumn('cabin_configuration');
            $table->dropColumn('date_registered');
        });
    }
};
