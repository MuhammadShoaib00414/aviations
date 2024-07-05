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
        Schema::table('departments', function (Blueprint $table) {
            $table->boolean('library')->after('name')->default(false);
            $table->boolean('sub_department')->after('library')->default(false);
            $table->string('sub_department_name')->after('sub_department')->nullable();
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn('library'); 
            $table->dropColumn('sub_department'); 
            $table->dropColumn('sub_department_name'); 
        
        });
    }
};
