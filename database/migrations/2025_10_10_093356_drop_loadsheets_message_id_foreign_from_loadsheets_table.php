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
        Schema::table('loadsheets', function (Blueprint $table) {
            if (Schema::hasColumn('loadsheets', 'message_id')) {
                try {
                    $table->dropForeign(['message_id']); // drops the FK

                    $table->dropIndex('loadsheets_message_id_index');
                } catch (\Exception $e) {
                    // Ignore if it doesn't exist
                }
            }
           
        });
    }

    public function down(): void
    {
        Schema::table('loadsheets', function (Blueprint $table) {
            $table->index('message_id');
            $table->foreign('message_id')
                ->references('id')
                ->on('messages')
                ->onDelete('cascade');
        });
    }
};
