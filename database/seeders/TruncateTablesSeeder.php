<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TruncateTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tables = ['modules', 'permissions']; 
        
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($tables as $table) {
            DB::table($table)->truncate();
            $this->command->info("Truncated table: {$table}");
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('Modules & Permissions tables truncated successfully!');
    }
}
