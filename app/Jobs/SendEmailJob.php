<?php

namespace App\Jobs;

  

use Illuminate\Bus\Queueable;

use Illuminate\Contracts\Queue\ShouldBeUnique;

use Illuminate\Contracts\Queue\ShouldQueue;

use Illuminate\Foundation\Bus\Dispatchable;

use Illuminate\Queue\InteractsWithQueue;

use Illuminate\Queue\SerializesModels;

use App\Mail\TestMail;

use Mail;
use Illuminate\Support\Facades\Log;
use PDF;
use App\Models\Admin\Flight;
use Illuminate\Http\Request;

  

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $details;


    /**

     * Create a new job instance.

     *

     * @return void

     */

    public function __construct($details)
    {

        $this->details = $details;
    }

  

    /**

     * Execute the job.

     *

     * @return void

     */

    // public function handle()
    // {
    //     $email = new TestMail();
    //     Mail::to($this->details['email'])->queue($email->delay(now()->addMinutes($this->details['delay'])));
    //     // Mail::to($this->details['email'])->send($email);
    // }
    public function handle()
    {
        try {
            Log::info('SendEmailJob started for flight ID: ' . $this->details['flight_id']);

            // Fetch FHR Report Data
            $fhrReportData = $this->details['fhr_report_data'];

            // Generate FHR report content
            $emailContent = view('pages.apps.airlines.partials.airline.fhr-detail-report', [
                'flight' => (object) $fhrReportData['flight'],
                'fhr' => (object) $fhrReportData['fhr'],
                'pts' => (object) $fhrReportData['pts'],
                'totalTimeOnLand' => $fhrReportData['totalTimeOnLand'],
                'totalCleaningTime' => $fhrReportData['totalCleaningTime'],
                'totalBoardingTime' => $fhrReportData['totalBoardingTime'],
                'inbound_pairing_flight' => $fhrReportData['inbound_pairing_flight'] ? (object) $fhrReportData['inbound_pairing_flight'] : null,
                'outbound_pairing_flight' => $fhrReportData['outbound_pairing_flight'] ? (object) $fhrReportData['outbound_pairing_flight'] : null,
                'totalFuelingTime' => $fhrReportData['totalFuelingTime'],
                'totalLoadingTime' => $fhrReportData['totalLoadingTime'],
                'totalUnloadingTime' => $fhrReportData['totalUnloadingTime'],
                'totalCateringTime' => $fhrReportData['totalCateringTime'],
                'totalLandMinute' => $fhrReportData['totalLandMinute'],
                'totalCleaningMinute' => $fhrReportData['totalCleaningMinute'],
                'totalBoardingMinute' => $fhrReportData['totalBoardingMinute'],
                'totalFuelingMinute' => $fhrReportData['totalFuelingMinute'],
                'totalLoadingMinute' => $fhrReportData['totalLoadingMinute'],
                'totalUnloadingMinute' => $fhrReportData['totalUnloadingMinute'],
                'trc' => (object) $fhrReportData['trc'],
                'staffs' => (object) $fhrReportData['staffs'],
                'flight_details' => $fhrReportData['flight_details'],
                'staff_option' => $fhrReportData['staff_option'] ? (object) $fhrReportData['staff_option'] : null,
                'airline_operation_type' => $fhrReportData['airline_operation_type'],
            ])->render();


            // Create the email with FHR report content
            $email = new TestMail();
            $email->setContent($emailContent);

            // Send the email
            Mail::to($this->details['email'])->queue($email);

            Log::info('Email sent successfully with FHR report content.');
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error in SendEmailJob: ' . $e->getMessage());

            // Send a simple email without the FHR report
            $fallbackEmail = new TestMail();
            Mail::to($this->details['email'])->send($fallbackEmail);

            Log::info('Fallback email sent due to error in FHR report generation.');
        }
    }

}