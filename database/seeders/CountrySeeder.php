<?php

namespace Database\Seeders;

use App\Models\Admin\Country;
use GuzzleHttp\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {

        $url = 'https://raw.githubusercontent.com/jpatokal/openflights/master/data/countries.dat';

        $client = new Client();
        $response = $client->get($url);
        $data = $response->getBody()->getContents();
        $lines = explode("\n", $data);

        foreach ($lines as $line) {
            $fields = str_getcsv($line, ',', '"');
            if(count($fields) > 2)
            {
                $country = Country::firstOrNew(['name' => $fields[0]]);
                $country->iso_code = $fields[1] ?? '';
                $country->dafif_code = $fields[2] ?? '';
                $country->save();

            }
        }
    }
}
