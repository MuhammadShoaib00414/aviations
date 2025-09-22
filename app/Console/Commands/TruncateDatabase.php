<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TruncateDatabase extends Command
{
    /**
     * Command signature.
     * Usage: php artisan db:truncate
     */
    protected $signature = 'db:truncate';

    /**
     * Command description.
     */
    protected $description = 'Truncate only the specified tables.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tables = [
            'aircraft',
            'aircraft_types',
            'airline',
            'aircraft_type_master',
            // 'flights', 'airlines', etc.
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($tables as $table) {
            DB::table($table)->truncate();
            $this->info("Truncated: {$table}");
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->info('✅ Selected tables truncated successfully.');
    }
}
