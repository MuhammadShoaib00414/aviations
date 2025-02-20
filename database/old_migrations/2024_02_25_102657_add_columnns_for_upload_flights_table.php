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
            if (!Schema::hasColumn('flights', 'temp_flight_schedule_id')) {
                $table->unsignedBigInteger('temp_flight_schedule_id')->after('id')->index()->nullable();
            }

            if (!Schema::hasColumn('flights', 'create_type')) {
                $table->enum('create_type', ['Upload', 'Auto','Manual'])->after('flight_special')->default('Auto');
            }

            if (!Schema::hasColumn('flights', 'created_by_id')) {
                $table->unsignedBigInteger('created_by_id')->after('create_type')->index()->nullable();
            }

            if (!Schema::hasColumn('flights', 'updated_by_id')) {
                $table->unsignedBigInteger('updated_by_id')->after('created_by_id')->index()->nullable();
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->dropColumn('temp_flight_schedule_id');
            $table->dropColumn('created_from');
            $table->dropColumn('created_by_id');
            $table->dropColumn('updated_by_id');
        });
    }
};
