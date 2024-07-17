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
        Schema::table('imap_msgs', function (Blueprint $table) {
            if (!Schema::hasColumn('imap_msgs', 'merge_message_id')) {
                $table->integer('merge_message_id')->after('id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('imap_msgs', function (Blueprint $table) {
            $table->dropColumn('merge_message_id');
        });
    }
};
