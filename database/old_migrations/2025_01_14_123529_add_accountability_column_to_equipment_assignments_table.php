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
        Schema::table('equipment_assignments', function (Blueprint $table) {
            //
            $table->enum('accountability', ['yes', 'no'])->default('no');
            $table->string('acc_attachment')->nullable();
            $table->string('acc_department')->nullable();
            $table->string('acc_position')->nullable();
            $table->string('acc_staff')->nullable();
            $table->enum('assign_staff', ['yes', 'no'])->default('no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipment_assignments', function (Blueprint $table) {
            //
            $table->dropColumn('accountability');
            $table->dropColumn('acc_attachment');
            $table->dropColumn('acc_department');
            $table->dropColumn('acc_position');
            $table->dropColumn('acc_staff');
            $table->dropColumn('assign_staff');

        });
    }
};
