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
            if (Schema::hasColumn('staff_sequences', 'shift_id')) {
                $table->dropColumn('shift_id');
            }

            $table->string('shift_name')->nullable()->after('row');
            $table->boolean('shift_type')->default(0)->after('loop_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_sequences', function (Blueprint $table) {
            $table->dropColumn(['shift_name', 'shift_type']);

            $table->unsignedBigInteger('shift_id')->nullable()->after('loop_count');
        });
    }
};