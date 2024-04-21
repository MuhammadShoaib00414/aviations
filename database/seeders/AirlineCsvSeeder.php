<?php

namespace Database\Seeders;

use App\Models\Admin\Airline;
use App\Models\Admin\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AirlineCsvSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = database_path('csv/airlines.csv');
        $delimiter = ',';
        $fileHandle = fopen($file, 'r');

        $headers = fgetcsv($fileHandle, 0, $delimiter);

        while (($row = fgetcsv($fileHandle, 0, $delimiter)) !== false)
        {
            $logo = $row[0];
            $name = $row[1];
            $iata = $row[2];
            $icao = $row[3];
            $callsign = $row[4];
            $countryName = $row[5];

            $country = Country::where('name', $countryName)->first();
            $countryId = $country ? $country->id : null;
            Airline::updateOrCreate(
                [ 'name' => $name],
                [
                'iata' => $iata,
                'icao' => $icao,
                'callsign' => $callsign,
                'country_id' => $countryId,
                'picture' => $logo
            ]);
        }


        fclose($fileHandle);
    }
}
