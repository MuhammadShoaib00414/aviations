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
        Schema::table('airline_contacts', function (Blueprint $table) {
            $table->string('name_department')->nullable()->after('name'); // Add after 'name' column if you want
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('airline_contacts', function (Blueprint $table) {
            $table->dropColumn('name_department');
        });
    }
};
