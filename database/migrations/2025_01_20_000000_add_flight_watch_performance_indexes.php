<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Helper function to check if index exists
        $indexExists = function($table, $indexName) {
            $indexes = DB::select("SHOW INDEX FROM {$table}");
            return collect($indexes)->contains('Key_name', $indexName);
        };

        // Add indexes for flight_sequences table
        if (!$indexExists('flight_sequences', 'idx_flight_sequences_datetime')) {
            DB::statement('CREATE INDEX idx_flight_sequences_datetime ON flight_sequences(scheduled_departure_time, scheduled_arrival_time)');
        }
        
        if (!$indexExists('flight_sequences', 'idx_flight_sequences_airports')) {
            DB::statement('CREATE INDEX idx_flight_sequences_airports ON flight_sequences(departure_airport_id, arrival_airport_id)');
        }
        
        if (!$indexExists('flight_sequences', 'idx_flight_sequences_airline')) {
            DB::statement('CREATE INDEX idx_flight_sequences_airline ON flight_sequences(airline_id)');
        }
        
        if (!$indexExists('flight_sequences', 'idx_flight_sequences_flight_id')) {
            DB::statement('CREATE INDEX idx_flight_sequences_flight_id ON flight_sequences(flight_id)');
        }
        
        // Add indexes for flights table
        if (!$indexExists('flights', 'idx_flights_status')) {
            DB::statement('CREATE INDEX idx_flights_status ON flights(status)');
        }
        
        if (!$indexExists('flights', 'idx_flights_datetime')) {
            DB::statement('CREATE INDEX idx_flights_datetime ON flights(flight_datetime)');
        }
        
        if (!$indexExists('flights', 'idx_flights_airports')) {
            DB::statement('CREATE INDEX idx_flights_airports ON flights(departure_airport_id, arrival_airport_id)');
        }
        
        if (!$indexExists('flights', 'idx_flights_airline')) {
            DB::statement('CREATE INDEX idx_flights_airline ON flights(airline_id)');
        }
        
        // Add indexes for airports table
        if (!$indexExists('airports', 'idx_airports_handling')) {
            DB::statement('CREATE INDEX idx_airports_handling ON airports(handling_airport)');
        }
        
        if (!$indexExists('airports', 'idx_airports_codes')) {
            DB::statement('CREATE INDEX idx_airports_codes ON airports(iata_code, icao_code)');
        }
        
        // Add indexes for airlines table
        if (!$indexExists('airline', 'idx_airlines_codes')) {
            DB::statement('CREATE INDEX idx_airlines_codes ON airline(iata, icao)');
        }
        
        // Add indexes for messages table (if exists)
        if (Schema::hasTable('messages')) {
            if (!$indexExists('messages', 'idx_messages_flight_id')) {
                DB::statement('CREATE INDEX idx_messages_flight_id ON messages(flight_id)');
            }
            
            if (!$indexExists('messages', 'idx_messages_type')) {
                DB::statement('CREATE INDEX idx_messages_type ON messages(message_type)');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Helper function to check if index exists
        $indexExists = function($table, $indexName) {
            $indexes = DB::select("SHOW INDEX FROM {$table}");
            return collect($indexes)->contains('Key_name', $indexName);
        };

        // Drop indexes for flight_sequences table
        if ($indexExists('flight_sequences', 'idx_flight_sequences_datetime')) {
            DB::statement('DROP INDEX idx_flight_sequences_datetime ON flight_sequences');
        }
        
        if ($indexExists('flight_sequences', 'idx_flight_sequences_airports')) {
            DB::statement('DROP INDEX idx_flight_sequences_airports ON flight_sequences');
        }
        
        if ($indexExists('flight_sequences', 'idx_flight_sequences_airline')) {
            DB::statement('DROP INDEX idx_flight_sequences_airline ON flight_sequences');
        }
        
        if ($indexExists('flight_sequences', 'idx_flight_sequences_flight_id')) {
            DB::statement('DROP INDEX idx_flight_sequences_flight_id ON flight_sequences');
        }
        
        // Drop indexes for flights table
        if ($indexExists('flights', 'idx_flights_status')) {
            DB::statement('DROP INDEX idx_flights_status ON flights');
        }
        
        if ($indexExists('flights', 'idx_flights_datetime')) {
            DB::statement('DROP INDEX idx_flights_datetime ON flights');
        }
        
        if ($indexExists('flights', 'idx_flights_airports')) {
            DB::statement('DROP INDEX idx_flights_airports ON flights');
        }
        
        if ($indexExists('flights', 'idx_flights_airline')) {
            DB::statement('DROP INDEX idx_flights_airline ON flights');
        }
        
        // Drop indexes for airports table
        if ($indexExists('airports', 'idx_airports_handling')) {
            DB::statement('DROP INDEX idx_airports_handling ON airports');
        }
        
        if ($indexExists('airports', 'idx_airports_codes')) {
            DB::statement('DROP INDEX idx_airports_codes ON airports');
        }
        
        // Drop indexes for airlines table
        if ($indexExists('airline', 'idx_airlines_codes')) {
            DB::statement('DROP INDEX idx_airlines_codes ON airline');
        }
        
        // Drop indexes for messages table
        if (Schema::hasTable('messages')) {
            if ($indexExists('messages', 'idx_messages_flight_id')) {
                DB::statement('DROP INDEX idx_messages_flight_id ON messages');
            }
            
            if ($indexExists('messages', 'idx_messages_type')) {
                DB::statement('DROP INDEX idx_messages_type ON messages');
            }
        }
    }
};
