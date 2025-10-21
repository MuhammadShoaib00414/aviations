<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */

    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();

        $today = Carbon::today();
        $schedule->command('app:flight-sequences '.$today->copy()->subDays(3)->toDateString())->everyTwoMinutes();
        // $schedule->command('app:flight-sequences '.$today->copy()->subDays(2)->toDateString())->everyFiveMinutes();
        // $schedule->command('app:flight-sequences '.$today->copy()->subDay(1)->toDateString())->everyFiveMinutes();
        $schedule->command('app:flight-sequences ' . $today->toDateString())->everyTwoMinutes();
        
        $schedule->command('app:flight-sequences '.$today->copy()->addDays(3)->toDateString())->everyTwoMinutes();
        

        $schedule->command('send:license-reminders')->daily();
        // $schedule->command('send:license-reminders')->everyFiveMinutes();
        $schedule->command('auto-timeout:employees')->hourly();
        $schedule->command('email:check')->everyTwoMinutes();
        $schedule->command('update:expired-announcements')->daily();
        $schedule->command('flight:scrape-flight-position')->everyFifteenMinutes();

        // $schedule->command('scrape-globe-data')->everyMinute();

        $schedule->command('flight:arrived-flight-position')->everyMinute();
       
        // if (env('TYPE') === 'DH') {
        //     // Schedule aircraft scraping command to run once daily
        //     $schedule->command('aircraft:scrape-planes-table')->daily();
        //     // Schedule flight position scraping to run every 45 minutes
        //     $schedule->command('flight:scrape-flight-position')->everyThirtyMinutes();
            
        //     // Schedule flight data scraping to run daily
        //     $schedule->command('update-flight-data')->daily();

        //     // Schedule flight position scraping to run every 45 minutes
        //     $schedule->command('update-flight-position')->everyTwoMinutes();
            
        // }

        // if (env('TYPE') === 'Live') {
        //     // Schedule aircraft scraping command to run once daily
        //     $schedule->command('update-aircraft-data')->daily();
        //     // Schedule flight position scraping to run every 45 minutes
        //     $schedule->command('update-flight-position')->everyTwoMinutes();

        // }
        
        // $schedule->command('app:future-flight-sequences')->dailyAt('00:01');
        $schedule->command('app:future-flight-sequences')->everyFourHours();
        //2-Oct-2025
        // $startDate1 = Carbon::now()->addDays(2)->format('Y-m-d');
        // $endDate1   = Carbon::now()->addDays(30)->format('Y-m-d'); 
        // $schedule->command("app:future-flight-sequences {$startDate1} {$endDate1}")->hourly();

        // $startDate2 = Carbon::now()->addMonthNoOverflow()->startOfMonth()->format('Y-m-d');
        // $endDate2   = Carbon::now()->addMonthNoOverflow()->endOfMonth()->format('Y-m-d'); 
        // $schedule->command("app:future-flight-sequences {$startDate2} {$endDate2}")->everyTwoHours();

        // $startDate3 = Carbon::now()->addMonthsNoOverflow(2)->startOfMonth()->format('Y-m-d');
        // $endDate3   = Carbon::now()->addMonthsNoOverflow(2)->endOfMonth()->format('Y-m-d');
        // $schedule->command("app:future-flight-sequences {$startDate3} {$endDate3}")
        //          ->everyThreeHours();
        //2-Oct-2025

        // $schedule->command('app:update-flight-identifier')->everyMinute();
        // $schedule->command('app:flight-sequences '.$today->copy()->addDays(1)->toDateString())->everyFiveMinutes();
        // $schedule->command('app:flight-sequences '.$today->copy()->addDays(2)->toDateString())->everyThirtyMinutes();
        // $schedule->command('app:flight-sequences '.$today->copy()->addDays(3)->toDateString())->everyThirtyMinutes();
        // $schedule->command('app:flight-sequences '.$today->copy()->addDays(4)->toDateString())->everyThirtyMinutes();
        // $schedule->command('app:flight-sequences '.$today->copy()->addDays(5)->toDateString())->everyThirtyMinutes();
        // $schedule->command('app:flight-sequences '.$today->copy()->addDays(6)->toDateString())->everyThirtyMinutes();
        // $schedule->command('app:flight-sequences '.$today->copy()->addDays(7)->toDateString())->everyThirtyMinutes();
        // $schedule->command('app:flight-sequences '.$today->copy()->addDays(8)->toDateString())->everyThirtyMinutes();

        $schedule->command('app:fetch-imap-manual ' . date('d.m.Y') . ' true')->everyFifteenMinutes();
        // $schedule->command('app:update-missing-data-flightaware')->everyTwoMinutes();

        // if (config("app.CLIENT_ID") == 3) {
        //     $schedule->command('app:flight-aware-s-d-t15-min')->everyMinute();
        //     $schedule->command('app:flight-aware-s-a-t15-min')->everyTwoMinutes();
        // } 
        $schedule->command('app:easyjet-flighs-update')->everyFiveMinutes();


        // $schedule->command('app:update-missing-data-12am')->dailyAt('00:01');
        $schedule->command('app:update-missing-data-easyjet')->everyFiveMinutes();
        

        $schedule->command('app:update-missing-data')->everyMinute();
        $schedule->command('app:update-flight-s-t-d15-min-data')->everyTwoMinutes();
        $schedule->command('app:update-std-one-hour-data')->everyThreeMinutes();
        $schedule->command('app:update-std-three-hours-data')->everyFiveMinutes();

        $schedule->command('app:flight-data-by-aircraft-reg')->everyTwoMinutes();



        // $schedule->command('app:send-atd-email')->everyTwoMinutes();
        $schedule->command('app:flight-data-by-aircraft-reg-7-days')->everyThreeMinutes(); //7-03-2025 Done

        // $schedule->command('app:update-schedule-missing-data')->everyMinute(); //7-03-2025
        // $schedule->command('app:update-missing-two-sector-data '.date('Y-m-d'))->everyMinute();
        $schedule->command('app:adjust-flight-timings')->everyMinute();
        // $schedule->command('app:etd-adjust-flight-timings')->everyMinute();

        $schedule->command('app:flight-colors-process')->everyMinute();

        $schedule->command('app:update-flight-numbers')->everyThirtyMinutes();
        $schedule->command('app:flight-numbers-pairing')->everyTwoHours();

        // $schedule->command('app:flight-number-verify')->everyTwoHours();

        $schedule->command('app:parse-imap-skipped-message')->everyThirtyMinutes();
        // $schedule->command('loadsheet:process')->everyFifteenMinutes();
        // $schedule->command('ucm-loadsheet:process')->everyFifteenMinutes();
        $schedule->command('cpm-loadsheet:process')->everyFifteenMinutes();
        // $schedule->command('ldm-loadsheet:process')->everyFifteenMinutes();
        $schedule->command('app:schedule-arrival-time-by-etd')->everyMinute();

        // $schedule->command('send:delay-notifications')->everyMinute();

        // $schedule->command('sync-aircraft-fr')->everyMinute();

        $schedule->command('imap:archive --chunk=2000')
            ->dailyAt('00:10') // runs every day at 00:10 AM
            ->withoutOverlapping()
            ->runInBackground();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
