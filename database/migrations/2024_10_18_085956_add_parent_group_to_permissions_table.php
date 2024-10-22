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
        Schema::table('permissions', function (Blueprint $table) {
            // Add module_id column as an unsigned big integer
            $table->unsignedBigInteger('module_id')->nullable()->after('guard_name');

            // Add rights column with enum type (All, Dept, None), default set to 'None'
            $table->enum('rights', ['All', 'Dept', 'None'])->default('None')->after('module_id');

            // Optional: if you have a modules table and want to establish a foreign key relationship
            // Uncomment the line below if a foreign key is required
            // $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            // Remove the module_id and rights columns in the rollback
            $table->dropColumn('module_id');
            $table->dropColumn('rights');

            // If you added a foreign key constraint, uncomment to drop it during rollback
            // $table->dropForeign(['module_id']);
        });
    }
};
