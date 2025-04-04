<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
use App\Models\Admin\Airport;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateFlightSTD15MinData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-flight-s-t-d15-min-data';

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
        $currentDateTime = Carbon::now();

        $thirtyMinutesNow = $currentDateTime->copy()->addMinutes(15);

        $flight = Flight::select('id')->whereBetween('scheduled_departure_time', [$currentDateTime, $thirtyMinutesNow])
            ->where('sdt_15_min',0)
            ->first();
        if($flight && function_exists('updateFlightStackDataApi')) {
            $callFrom   =   'UpdateFlightSTD15MinData';
            updateFlight($flight->id,$callFrom);
        }

        if (config('app.url') == "https://dh.avsysdev.com") {
            //New logic
            $h_airports =   Airport::where('handling_airport', 1)->pluck('id')->toArray();
            $startDate = Carbon::yesterday()->startOfDay();
            $endDate = Carbon::today()->endOfDay();

            $cutoffTime = Carbon::now()->subMinutes(15);

            $flight = Flight::select('id','airline_id','flight_info','scheduled_departure_time','atd','ata','tdn','abn')
                        ->where('fr_status', 0)
                        ->where('flight_datetime', '>=', $startDate)
                        ->where('flight_datetime', '<=', $endDate)
                        ->where('scheduled_departure_time', '<', $cutoffTime)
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
                        ->orderBy('scheduled_departure_time', 'asc')
                        ->first();
            if (!empty($flight)) {
                flightAware15Min($flight->id,'fr_status',1);
            }
            //New logic
        }

        return Command::SUCCESS;
    }
}
