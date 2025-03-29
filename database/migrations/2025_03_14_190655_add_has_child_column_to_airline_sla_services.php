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
        Schema::table('airline_sla_services', function (Blueprint $table) {
            //
            $table->boolean('has_child')->default(false)->after('type');
            $table->json('child_service_data')->nullable()->after('has_child');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('airline_sla_services', function (Blueprint $table) {
            //
            $table->dropColumn('has_child');
            $table->dropColumn('child_service_data');
        });
    }
};
