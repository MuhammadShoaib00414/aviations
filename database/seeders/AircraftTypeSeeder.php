<?php

namespace Database\Seeders;

use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AircraftTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run()
    {

        $csvData = fopen(database_path('csv/aircraft_type.csv'), 'r');
        $transRow = true;
        while (($row = fgetcsv($csvData, 100, ',')) !== false) {
            if (!$transRow) {
                $airline = Airline::where('icao', $row[6])->first();

                AircraftType::Create(
                   ['name' => $row[0],
                    'iata_name' => $row[1],
                    'icao' => $row[2],
                    'airline_id' => $airline ? $airline->id : null,
                    'config_a' => ($row[8] == 'Empty') ? 0 : $row[8],
                    'config_c' => ($row[9] == 'Empty') ? 0 : $row[9],
                    'config_w' => ($row[10] == 'Empty') ? 0 : $row[10],
                    'config_y' => ($row[11] == 'Empty') ? 0 : $row[11],
                ]);
            }
            $transRow = false;
        }
        fclose($csvData);
    }
}
