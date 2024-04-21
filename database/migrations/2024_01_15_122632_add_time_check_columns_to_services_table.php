<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimeCheckColumnsToServicesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->boolean('turn_time_check')->default(0);
            $table->boolean('arr_time_check')->default(0);
            $table->boolean('dep_time_check')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('turn_time_check');
            $table->dropColumn('arr_time_check');
            $table->dropColumn('dep_time_check');
        });
    }
}

