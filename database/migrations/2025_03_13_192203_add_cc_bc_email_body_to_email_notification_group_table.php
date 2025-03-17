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
        Schema::table('email_notification_group', function (Blueprint $table) {
            $table->string('cc')->nullable()->after('disabled'); 
            $table->string('bc')->nullable()->after('cc'); 
            $table->text('email_body')->nullable()->after('bc'); 
            $table->string('email_subject')->nullable()->after('email_body');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('email_notification_group', function (Blueprint $table) {
            $table->dropColumn('cc');
            $table->dropColumn('bc');
            $table->dropColumn('email_body');
            $table->dropColumn('email_subject');
        });
    }
};
