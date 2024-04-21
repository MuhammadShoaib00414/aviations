<?php

namespace Database\Seeders;

use App\Models\Admin\Country;
use App\Models\AircraftRegistrationPrefix;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AircraftRegistrationPrefixSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $file = database_path('csv/reg_prefix.csv');
        $delimiter = ',';
        $fileHandle = fopen($file, 'r');

        $headers = fgetcsv($fileHandle, 0, $delimiter);

        while (($row = fgetcsv($fileHandle, 0, $delimiter)) !== false)
        {
            $countryName = $row[0];
            $prefix = $row[1];
            $country = Country::where('name', $countryName)->first();
            $countryId = $country ? $country->id : null;
            AircraftRegistrationPrefix::create([
            'prefix' => $prefix,
            'country_id' => $countryId
            ]);
        }

        fclose($fileHandle);
    }
}
