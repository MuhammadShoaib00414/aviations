<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use App\Models\Admin\FlightNumber;
use Illuminate\Console\Command;

class UpdateFlightNumbers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-flight-numbers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom command for update flight numbers for missing data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flightNumbers = FlightNumber::whereNotNull('airline_id')
                        ->where(function($query) {
                            $query->whereNull('departure_airport_id')
                                ->orwhere('departure_airport_id',0)
                                ->orWhereNull('arrival_airport_id')
                                ->orwhere('arrival_airport_id',0);
                        })
                        ->get();

        if (isset($flightNumbers) && count($flightNumbers) > 0) {
            foreach ($flightNumbers as $flightNumber) {
                $flight = Flight::where('master_id',$flightNumber->id)
                        ->whereNotNull('airline_id')
                        ->whereNotNull('departure_airport_id')
                        ->whereNotNull('arrival_airport_id')
                        ->latest()
                        ->first();

                if (!empty($flight)) {
                    $update_data = [];
                    /*if (empty($flightNumber->airline_id)) {
                        $update_data['airline_id']  =   $flight->airline_id??null;
                    }*/
                    if (empty($flightNumber->departure_airport_id) || $flightNumber->departure_airport_id == 0  ) {
                        $update_data['departure_airport_id']  =   $flight->departure_airport_id??null;
                    }
                    if (empty($flightNumber->arrival_airport_id) || $flightNumber->arrival_airport_id == 0  ) {
                        $update_data['arrival_airport_id']  =   $flight->arrival_airport_id??null;
                    }
                    if (count($update_data) > 0) {
                        $flightNumber->update($update_data);
                    }
                }
            }
        }
        return Command::SUCCESS;
    }
}
