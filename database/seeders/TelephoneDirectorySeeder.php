<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TelephoneDirectory; // Correct namespace for the model

class TelephoneDirectorySeeder extends Seeder
{
    public function run(): void
    {
        TelephoneDirectory::create([
            'name' => 'John Doe',
            'phone_number' => '1234567890',
            'email' => 'john.doe@example.com',
            'address' => '123 Example St',
            'type' => 'airline',
            'airline_id' => 1,
            'airport_id' => 1,
        ]);
    }
}
