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
        Schema::table('license_approval_email_notifis', function (Blueprint $table) {
            $table->timestamp('created_by_time')->nullable()->after('created_by');
            $table->timestamp('updated_by_time')->nullable()->after('updated_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('license_approval_email_notifis', function (Blueprint $table) {
            //
        });
    }
};
