<?php

namespace Database\Seeders;

use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AircraftCsvSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = database_path('csv/aircraft_reg.csv');
        $aircraftData = array_map('str_getcsv', file($file));

        $headers = array_shift($aircraftData);

        foreach ($aircraftData as $row) {
            $aircraft = array_combine($headers, $row);

            $aircraftType = AircraftType::where('icao', $aircraft['TypeICAO'])->first();
            $airline = Airline::where('icao', $aircraft['AirlineICAO'])->first();
            Aircraft::updateOrCreate(
                ['name' => $aircraft['AircraftReg']],
                [
                    'mvt_name' => $aircraft['MVT'] ?? null,
                    'hex_code' =>  ($aircraft['HEXCode'] == 'Empty') ? null : $aircraft['HEXCode'],
                    'aircraft_type_id' =>  $aircraftType->id ?? null,
                    'airline_id' =>  $airline ? $airline->id : null,
                    'config_a' =>  ($aircraft['F'] == 'Empty') ? 0 : $aircraft['F'],
                    'config_c' =>  ($aircraft['C'] == 'Empty') ? 0 : $aircraft['C'],
                    'config_w' =>  ($aircraft['W'] == 'Empty') ? 0 : $aircraft['W'],
                    'config_y' =>  ($aircraft['Y'] == 'Empty') ? 0 : $aircraft['Y'],
                ]
            );
        }
    }
}
