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
        Schema::table('client_configurations', function (Blueprint $table) {
            $table->string('country_name')->nullable();
            $table->string('country_code', 5)->nullable(); // 2-letter ISO code like 'GB'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('client_configurations', function (Blueprint $table) {
            //
        });
    }
};
