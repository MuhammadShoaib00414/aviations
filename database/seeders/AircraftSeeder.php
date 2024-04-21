<?php

namespace Database\Seeders;

use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use GuzzleHttp\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AircraftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {

        $url = 'https://raw.githubusercontent.com/jpatokal/openflights/master/data/planes.dat';

        $client = new Client();
        $response = $client->get($url);
        $data = $response->getBody()->getContents();
        $lines = explode("\n", $data);

        $airlineIds = Airline::pluck('id')->toArray();

        foreach ($lines as $line) {
            $fields = str_getcsv($line, ',', '"');
            if (count($fields) > 2) {

                $fields = array_map(function ($field) {
                    return $field === '\N' ? null : $field;
                }, $fields);

                $aircraft = AircraftType::firstOrNew(['icao' => $fields[2]]);
                $aircraft->name = $fields[0] ?? null;
                $aircraft->iata_name = $fields[1] ?? null;
                $randomAirlineId = $airlineIds[array_rand($airlineIds)];
                $aircraft->airline_id = $randomAirlineId;

                $aircraft->save();
            }
        }
    }
}
