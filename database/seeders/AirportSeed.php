<?php

namespace Database\Seeders;

use App\Models\Admin\Airport;
use App\Models\Admin\Country;
use GuzzleHttp\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AirportSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {

        $url = 'https://raw.githubusercontent.com/jpatokal/openflights/master/data/airports.dat';

        $client = new Client();
        $response = $client->get($url);
        $data = $response->getBody()->getContents();
        $lines = explode("\n", $data);

        foreach ($lines as $line) {
            $fields = str_getcsv($line, ',', '"');
            if (count($fields) > 2) {

                $fields = array_map(function ($field) {
                    return $field === '\N' ? null : $field;
                }, $fields);

                $countryName = $fields[3];
                $country = Country::where('name', $countryName)->first();
                $countryId = $country ? $country->id : null;

                $airport = Airport::firstOrNew(['openflight_id' => $fields[0]]);
                $airport->name = $fields[1] ?? null;
                $airport->city = $fields[2] ?? null;
                $airport->country_id = $countryId ?? null;
                $airport->iata_code = $fields[4] ?? null;
                $airport->icao_code = $fields[5] ?? null;
                $airport->latitude = $fields[6] ?? null;
                $airport->longitude = $fields[7] ?? null;
                $airport->elevation_ft = $fields[8] ?? null;
                $airport->timezone = $fields[9] ?? null;
                $airport->dst = $fields[10] ?? null;
                $airport->tz_database_time_zone = $fields[11] ?? null;
                $airport->save();
            }
        }
    }
}
