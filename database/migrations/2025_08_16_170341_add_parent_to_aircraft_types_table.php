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
            $table->bigInteger('parent')
                  ->default('0')
                  ->after('landing_weight'); // jis column k baad add karna ho wo dal dein
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft_types', function (Blueprint $table) {
            $table->dropColumn('parent');
        });
    }
};
