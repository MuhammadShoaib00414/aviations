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
        Schema::table('flights', function (Blueprint $table) {
            if (!Schema::hasColumn('flights', 'note_1')) {
                $table->string('note_1')->after('scrapper_failed')->nullable();
            }
            if (!Schema::hasColumn('flights', 'note_2')) {
                $table->string('note_2')->after('note_1')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->dropColumn('note_1');
            $table->dropColumn('note_2');
        });
    }
};
