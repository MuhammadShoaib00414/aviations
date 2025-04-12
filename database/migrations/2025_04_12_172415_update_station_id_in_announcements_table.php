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
        Schema::table('announcements', function (Blueprint $table) {
            // 1. First drop the foreign key constraint
            $table->dropForeign(['station_id']);
            
            // 2. Create a temporary string column
            $table->string('station_id_temp')->nullable()->after('station_id');
        });

        // 3. Copy data from old to new column (convert to string)
        DB::table('announcements')->update([
            'station_id_temp' => DB::raw('station_id')
        ]);

        Schema::table('announcements', function (Blueprint $table) {
            // 4. Remove the original column
            $table->dropColumn('station_id');
            
            // 5. Rename the temp column to original name
            $table->renameColumn('station_id_temp', 'station_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            // 1. Create a temporary integer column
            $table->unsignedBigInteger('station_id_temp')->nullable()->after('station_id');
        });

        // 2. Copy data back (only if values are numeric)
        DB::table('announcements')
            ->whereRaw('station_id REGEXP "^[0-9]+$"')
            ->update([
                'station_id_temp' => DB::raw('CAST(station_id AS UNSIGNED)')
            ]);

        Schema::table('announcements', function (Blueprint $table) {
            // 3. Remove the string column
            $table->dropColumn('station_id');
            
            // 4. Rename the temp column
            $table->renameColumn('station_id_temp', 'station_id');
            
            // 5. Re-add the foreign key
            $table->foreign('station_id')
                  ->references('id')
                  ->on('airports')
                  ->onDelete('set null');
        });
    }
};
