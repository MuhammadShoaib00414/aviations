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
           $table->decimal('total_hours',7,2)->nullable()->after('row');
           $table->decimal('working_hours',5,2)->nullable()->after('total_hours');
           $table->integer('total_gap_minutes')->nullable()->after('working_hours');
           $table->string('terminal_name')->nullable()->after('airport_id');
        //    $table->boolean('break_deducted')->default(false);
            // $table->dropColumn('total_working_hours');
            // $table->dropColumn('total_hours');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_sequences', function (Blueprint $table) {
            $table->dropColumn('total_hours');
            $table->dropColumn('total_gap_minutes');
            $table->dropColumn('terminal_name');
            // $table->dropColumn('break_deducted');

        });
    }
};
