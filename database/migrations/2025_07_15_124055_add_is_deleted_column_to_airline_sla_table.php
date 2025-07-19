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
        Schema::table('airline_sla', function (Blueprint $table) {
            //
            $table->boolean('is_deleted')->default(false)->after('service_id')->comment('Indicates if the record is deleted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('airline_sla', function (Blueprint $table) {
            //
            $table->dropColumn('is_deleted');
        });
    }
};
