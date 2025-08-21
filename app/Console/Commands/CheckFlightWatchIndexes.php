<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CheckFlightWatchIndexes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flight-watch:check-indexes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check which flight watch performance indexes exist';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking flight watch performance indexes...');
        
        $requiredIndexes = [
            'flight_sequences' => [
                'idx_flight_sequences_datetime',
                'idx_flight_sequences_airports',
                'idx_flight_sequences_airline',
                'idx_flight_sequences_flight_id'
            ],
            'flights' => [
                'idx_flights_status',
                'idx_flights_datetime',
                'idx_flights_airports',
                'idx_flights_airline'
            ],
            'airports' => [
                'idx_airports_handling',
                'idx_airports_codes'
            ],
            'airlines' => [
                'idx_airlines_codes'
            ]
        ];

        if (Schema::hasTable('messages')) {
            $requiredIndexes['messages'] = [
                'idx_messages_flight_id',
                'idx_messages_type'
            ];
        }

        $missingIndexes = [];
        $existingIndexes = [];

        foreach ($requiredIndexes as $table => $indexes) {
            if (!Schema::hasTable($table)) {
                $this->warn("Table '{$table}' does not exist!");
                continue;
            }

            $existingTableIndexes = DB::select("SHOW INDEX FROM {$table}");
            $existingIndexNames = collect($existingTableIndexes)->pluck('Key_name')->unique()->toArray();

            foreach ($indexes as $indexName) {
                if (in_array($indexName, $existingIndexNames)) {
                    $existingIndexes[] = "✓ {$table}.{$indexName}";
                } else {
                    $missingIndexes[] = "✗ {$table}.{$indexName}";
                }
            }
        }

        $this->info("\nExisting indexes:");
        foreach ($existingIndexes as $index) {
            $this->line($index);
        }

        if (!empty($missingIndexes)) {
            $this->warn("\nMissing indexes:");
            foreach ($missingIndexes as $index) {
                $this->line($index);
            }
            
            $this->info("\nRun the migration to create missing indexes:");
            $this->line('php artisan migrate');
        } else {
            $this->info("\nAll required indexes are already present! 🎉");
        }

        return Command::SUCCESS;
    }
}

