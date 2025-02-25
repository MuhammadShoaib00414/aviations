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
            if (!Schema::hasColumn('flights', 'status')) {
                $table->enum('status', ['Active', 'Cancelled','Removed'])->after('note_2')->default('Active');
            }
            if (!Schema::hasColumn('flights', 'cancellation_reason')) {
                $table->string('cancellation_reason')->after('status')->nullable();
            }
            if (!Schema::hasColumn('flights', 'cancellation_received_at')) {
                $table->string('cancellation_received_at')->after('cancellation_reason')->nullable();
            }
            if (!Schema::hasColumn('flights', 'sod_completed')) {
                $table->tinyInteger('sod_completed')->after('cancellation_received_at')->nullable();
            }
            if (!Schema::hasColumn('flights', 'removal_reason')) {
                $table->string('removal_reason')->after('sod_completed')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('cancellation_reason');
            $table->dropColumn('cancellation_received_at');
            $table->dropColumn('sod_completed');
            $table->dropColumn('removal_reason');
        });
    }
};
