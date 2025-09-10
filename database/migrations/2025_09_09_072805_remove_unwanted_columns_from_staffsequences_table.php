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
            $table->dropColumn([
                'total_hours',
                'working_hours',
                'total_gap_minutes',
                'is_info',
                'left_out',
                'others',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_sequences', function (Blueprint $table) {
            $table->integer('total_hours')->nullable();
            $table->integer('working_hours')->nullable();
            $table->integer('total_gap_minutes')->nullable();
            $table->boolean('is_info')->default(0);
            $table->boolean('left_out')->default(0);
            $table->string('others')->nullable();
        });
    }
};
