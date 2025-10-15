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
            $table->longText('message')
                  ->charset('utf8mb4')
                  ->collation('utf8mb4_unicode_ci')
                  ->nullable(false)
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('imap_msgs', function (Blueprint $table) {
            $table->text('message')
                  ->charset('utf8mb4')
                  ->collation('utf8mb4_unicode_ci')
                  ->nullable(false)
                  ->change();
        });
    }
};
