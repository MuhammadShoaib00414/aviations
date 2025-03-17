<?php

namespace App\Console\Commands;

use App\Models\Admin\Flight;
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
            \Log::info($callFrom);
            updateFlightStackDataApi($flight->id,$callFrom);
        }

        return Command::SUCCESS;
    }
}
