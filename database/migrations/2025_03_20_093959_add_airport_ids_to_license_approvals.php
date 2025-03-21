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
        Schema::table('license_approvals', function (Blueprint $table) {
            $table->text('airport_ids')->nullable()->after('type'); // Store multiple IDs as text
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('license_approvals', function (Blueprint $table) {
            $table->dropColumn('airport_ids');
        });
    }
};
