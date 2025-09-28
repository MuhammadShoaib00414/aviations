<?php

namespace App\Console\Commands;
use App\Models\Admin\Flight;
use Carbon\Carbon;
use Illuminate\Console\Command;

class EasyjetFlighsUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:easyjet-flighs-update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flight = Flight::where('scrapper_failed', 0)
            ->where(function($query) {
                $query->where('airline_id', 98)
                        ->orWhere('airline_id', 99);
            })
            ->where('scheduled_arrival_time', '>=', Carbon::today()->startOfDay()->toDateTimeString())
            ->orderBy('flight_datetime', 'ASC')
            ->first();
        if($flight && function_exists('updateFlight')) {
            // \Log::info("EasyjetFlighsUpdate ".$flight->flight_datetime.'=='.$flight->flight_info);
            $callFrom   =   'UpdateMissingData';
            updateFlight($flight->id,$callFrom);
        }
    }
}
