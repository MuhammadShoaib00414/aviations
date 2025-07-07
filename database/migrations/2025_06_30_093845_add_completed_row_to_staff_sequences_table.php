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
        Schema::table('staff_sequences', function (Blueprint $table) {
        // $table->boolean('completed_row')->default(false)->after('row');
        // $table->boolean('is_break')->default(false)->after('loop_count');
        $table->boolean('is_travel')->default(false)->after('is_break');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_sequences', function (Blueprint $table) {
        $table->dropColumn('completed_row');
        $table->dropColumn('is_break');
        $table->dropColumn('is_travel');
        });
    }
};
