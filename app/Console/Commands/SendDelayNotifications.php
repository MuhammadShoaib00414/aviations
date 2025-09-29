<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin\DelayCode;
use App\Models\Admin\FlightDelays;
use App\Models\Admin\EmailNotificationGroup;
use App\Models\Admin\Flight;
use Illuminate\Support\Facades\Mail;
use App\Mail\FlightDelayNotificationMail;
use Illuminate\Support\Facades\Log;

class SendDelayNotifications extends Command
{
    protected $signature = 'send:delay-notifications';
    protected $description = 'Send delay notifications based on delay codes and flight delays';

    public function handle()
    {
        //Log::info('Starting delay notifications process...');

        // Fetch all active delay codes with email notification groups
        // $delayCodes = DelayCode::with('emailNotificationGroup')->get();
        $delayCodes = DelayCode::whereHas('emailNotificationGroup')->with('emailNotificationGroup')->get();

        //Log::info('Fetched ' . $delayCodes->count() . ' delay codes.');
        // $this->info($delayCodes);

        foreach ($delayCodes as $delayCode) {
            //Log::info('Processing delay code: ' . $delayCode->id . ' (Numeric Code: ' . $delayCode->numeric_code . ', Alpha Code: ' . $delayCode->alpha_code . ')');
            // $this->info('Processing delay code: ' . $delayCode->id . ' (Numeric Code: ' . $delayCode->numeric_code . ', Alpha Code: ' . $delayCode->alpha_code . ')');
            // $this->info($delayCode->emailNotificationGroup);
            // $this->info($delayCodes);

            // Check if email notification group is enabled
            if ($delayCode->emailNotificationGroup && !$delayCode->emailNotificationGroup->disabled) {
                //Log::info('Email notification group is enabled for delay code: ' . $delayCode->id);
                // $this->info('Email notification group is enabled for delay code: ' . $delayCode->id);
                // Fetch emails from email notification group
                
                $emails = explode(';', $delayCode->emailNotificationGroup->email_addresses); // Semicolon separated emails
                $emails = array_map('trim', $emails); // Trim whitespace from emails
                $emails = implode(',', $emails); // Convert to comma separated emails
                //Log::info('Fetched emails for delay code: ' . $delayCode->id . ' - ' . $emails);

                // Fetch matching flight delays
                $flightDelays = FlightDelays::where('delay_type', $delayCode->delay_type)
                    ->where('delay_code', $delayCode->numeric_code)
                    ->get();
                // $this->info($flightDelays);
                    
                //Log::info('Fetched ' . $flightDelays->count() . ' flight delays for delay code: ' . $delayCode->id);
                // if ($flightDelays->email_sent === 0) {
                    foreach ($flightDelays as $flightDelay) {
                        if ($flightDelay->email_sent === 0) {

                        //Log::info('Processing flight delay: ' . $flightDelay->id);
                        $this->info('Processing flight delay: ' . $flightDelay->id);

                        // Fetch flight details
                        // $flight = Flight::find($flightDelay->flight_id);

                        $flight = Flight::where('id', $flightDelay->flight_id)
                        ->where('airline_id', $delayCodes->airline)
                        ->get();
                         $this->info($flightDelay->flight_id,$delayCodes->airline);
                        
                        if ($flight) {
                            //Log::info('Flight details found for flight delay: ' . $flightDelay->id);

                            // Prepare email content
                            $emailContent = [
                                'Flight_No' => $flight->flight_info ?? 'N/A',
                                'delay_type' => $delayCode->delay_type ?? 'N/A',
                                'delay_code' => ($delayCode->alpha_code ?? '') . ($delayCode->numeric_code ?? ''), // Example: DL89
                                'delay_date' => $flightDelay->delay_date ?? 'N/A',
                            ];

                            // Replace placeholders in email body and subject
                            $emailBody = str_replace(
                                ['{Flight_No}', '{delay_type}', '{delay_code}', '{delay_date}'],
                                [
                                    $emailContent['Flight_No'],
                                    $emailContent['delay_type'],
                                    $emailContent['delay_code'],
                                    $emailContent['delay_date'],
                                ],
                                $delayCode->emailNotificationGroup->email_body
                            );

                            $emailSubject = str_replace(
                                ['{Flight_No}', '{delay_type}', '{delay_code}', '{delay_date}'],
                                [
                                    $emailContent['Flight_No'],
                                    $emailContent['delay_type'],
                                    $emailContent['delay_code'],
                                    $emailContent['delay_date'],
                                ],
                                $delayCode->emailNotificationGroup->email_subject
                            );

                            //Log::info('Email content prepared for flight delay: ' . $flightDelay->id);

                            // Send email to all addresses in the email notification group
                            foreach (explode(',', $emails) as $email) {
                                //Log::info('Sending email to: ' . $email);
                                // Mail::to(trim($email))->queue(new FlightDelayNotificationMail([
                                //     'email_subject' => $emailSubject,
                                //     'email_body' => $emailBody,
                                // ]));
                                Mail::to(trim($email))
                                    ->queue(
                                        (new FlightDelayNotificationMail([
                                            'email_subject' => $emailSubject,
                                            'email_body' => $emailBody,
                                        ]))->onQueue('delay_emails_send')
                                    );
                            }
                            $delay = FlightDelays::find($flightDelay->id);
                            $delay->email_sent = true;
                            $delay->save();
                        } else {
                            Log::warning('Flight details not found for flight delay: ' . $flightDelay->id);
                        }
                    }
                }
            } else {
                //Log::info('Email notification group is disabled or not found for delay code: ' . $delayCode->id);
            }
        }

        //Log::info('Delay notifications process completed.');
        $this->info('Delay notifications sent successfully.');
    }
}
