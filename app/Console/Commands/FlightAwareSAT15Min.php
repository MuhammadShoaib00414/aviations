<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use App\Models\Admin\Airport;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class FlightAwareSAT15Min extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:flight-aware-s-a-t15-min';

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
        // if (config('app.url') == "https://dh.avsysdev.com") {
            $h_airports =   Airport::where('handling_airport', 1)->pluck('id')->toArray();
            $startDate = Carbon::yesterday()->startOfDay();
            $endDate = Carbon::today()->endOfDay();

            $cutoffTime = Carbon::now()->subMinutes(15);

            $flight = Flight::select('id','airline_id','flight_info','scheduled_departure_time','scheduled_arrival_time','atd','ata','tdn','abn')
                        ->where('fr_sat_status', 0)
                        ->where('flight_datetime', '>=', $startDate)
                        ->where('flight_datetime', '<=', $endDate)
                        ->where('scheduled_arrival_time', '<', $cutoffTime)
                        ->where(function ($query) {
                            $query->whereNull('ata')
                                  ->orWhereNull('atd')
                                  ->orWhereNull('tdn')
                                  ->orWhereNull('abn');
                        })
                        ->where(function ($query) use ($h_airports) {
                            $query->whereIn('departure_airport_id', $h_airports)
                                  ->orWhereIn('arrival_airport_id', $h_airports);
                        })
                        ->whereHas('airline')
                        ->orderBy('scheduled_arrival_time', 'asc')
                        ->first();
            \Log::info("app:flight-aware-s-a-t15-min");
            if (!empty($flight)) {
                flightAware15Min($flight->id,'fr_sat_status',1);
            }
        // }
    }
}
