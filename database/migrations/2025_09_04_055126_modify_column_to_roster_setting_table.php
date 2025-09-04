<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
  // First, update any NULL values to the default value
  DB::statement("UPDATE roster_setting SET reporting_type = 'by_default' WHERE reporting_type IS NULL");
  DB::statement("UPDATE roster_setting SET release_type = 'by_default' WHERE release_type IS NULL");
  
  // Now modify the columns
  Schema::table('roster_setting', function (Blueprint $table) {
      $table->enum('reporting_type', ['by_sla', 'all_slas', 'by_default'])
            ->default('by_default')
            ->notNull()
            ->change();
            
      $table->enum('release_type', ['by_sla', 'all_slas', 'by_default'])
            ->default('by_default')
            ->notNull()
            ->change();
  });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roster_setting', function (Blueprint $table) {
            $table->enum('reporting_type', ['by_sla', 'all_slas', 'by_default'])
                  ->default('by_default')
                  ->nullable()
                  ->change();
                  
            $table->enum('release_type', ['by_sla', 'all_slas', 'by_default'])
                  ->default('by_default')
                  ->nullable()
                  ->change();
        });
    }
};
