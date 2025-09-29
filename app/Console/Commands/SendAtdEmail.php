<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\EmailNotificationFhr;
use App\Jobs\SendEmailJob;
use Illuminate\Support\Facades\Log;

class SendAtdEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-atd-email';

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
        $startDate = Carbon::yesterday()->startOfDay();
        $endDate = Carbon::today()->endOfDay();

        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();

        $flights = Flight::whereNotNull('atd')
            ->where('flight_datetime', '>=', $startDate)
            ->where('flight_datetime', '<=', $endDate)
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                      ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->whereHas('airline')
            ->where('atd_email_send',0)
            ->orderBy('id', 'DESC')
            ->limit(10)
            ->get();
        foreach ($flights as $key => $flight) {
            $handling_airport_id = "";
            if (in_array($flight->arrival_airport_id, $h_airports)) {
                $handling_airport_id = $flight->arrival_airport_id;
            } elseif (in_array($flight->departure_airport_id, $h_airports)) {
                $handling_airport_id = $flight->departure_airport_id;
            }

            if (!empty($handling_airport_id)) {
                $EmailNotificationFhr = EmailNotificationFhr::where([
                    'airline_id' => $flight->airline_id,
                    'airport_id' => $handling_airport_id
                ])->first();

                if (!empty($EmailNotificationFhr)) {
                    $details = [
                        'email' => json_decode($EmailNotificationFhr->emails),
                        // 'delay' => $EmailNotificationFhr->atd_mintues,
                        'flight_id' => $flight->id,
                    ];
                    $flight->update(['atd_email_send'=>2]);
                    // Dispatch Email Job
                    // dispatch(new SendEmailJob($details))->delay(now()->addMinutes($EmailNotificationFhr->atd_mintues));
                    dispatch((new SendEmailJob($details))->delay(now()->addMinutes($EmailNotificationFhr->atd_mintues))->onQueue('SendEmailJobFhr'));

                    // Log::info("SendAtdEmail for Flight#".$flight->id.' Flight Number#'.$flight->flight_info);
                } else {
                    $flight->update(['atd_email_send'=>1]); //Skip
                }
            }
        }
    }
}
