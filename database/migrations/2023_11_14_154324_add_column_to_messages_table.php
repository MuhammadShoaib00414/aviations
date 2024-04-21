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
        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'is_arrival')) {
                $table->unsignedInteger('is_arrival')->after('message')->default(0);
            }
            if (!Schema::hasColumn('messages', 'subject')) {
                $table->text('subject')->after('is_arrival')->nullable();
            }
            if (!Schema::hasColumn('messages', 'source')) {
                $table->string('source')->after('subject')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            //
        });
    }
};
