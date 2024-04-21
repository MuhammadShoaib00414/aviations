<?php

namespace Database\Seeders;

use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Country;
use GuzzleHttp\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AirlineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {

        $url = 'https://raw.githubusercontent.com/jpatokal/openflights/master/data/airlines.dat';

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

                $countryName = $fields[6];
                $country = Country::where('name', $countryName)->first();
                $countryId = $country ? $country->id : null;

                $airline = Airline::firstOrNew(['unique_id' => $fields[0]]);
                $airline->name = $fields[1] ?? null;
                $airline->alias = $fields[2] ?? null;
                $airline->iata = $fields[3] ?? null;
                $airline->icao = $fields[4] ?? null;
                $airline->callsign = $fields[5] ?? null;
                $airline->country_id = $countryId ?? null;
                $airline->active = $fields[7] ?? null;
                $airline->save();
            }
        }
    }

}
