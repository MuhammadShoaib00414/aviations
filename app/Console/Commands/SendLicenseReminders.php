<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\HRM\Employee;
use App\Models\Notification;
use Illuminate\Console\Command;
use App\Mail\LicenseReminderMail;
use App\Services\FirebaseService;
use App\Models\LicenseReminderLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\LicenseApprovalEmailNotifi;
use Illuminate\Support\Facades\DB; // Add this line

class SendLicenseReminders extends Command
{
    protected $signature = 'send:license-reminders';
    protected $description = 'Send license approval reminders based on reminder period';
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        parent::__construct(); // This is required!

        $this->firebaseService = $firebaseService;
    }
    // public function handle()
    // {
    //     // Fetch all active license approvals
    //     $licenseApprovals = LicenseApprovalEmailNotifi::where('disabled', false)->get();

    //     foreach ($licenseApprovals as $license) {
    //         // Calculate the expiry date range based on reminder period
    //         $reminderDate = now()->addDays($license->reminder_period);

    //         // Debugging: Print reminder period and calculated reminder date
    //         $this->info("Reminder Period: {$license->reminder_period} days");
    //         $this->info("Reminder Date: {$reminderDate}");

    //         // Fetch employees whose licenses are expiring within the reminder period
    //         $expiringLicenses = DB::table('hrm_attach_license')
    //             ->join('hrm_employees', 'hrm_attach_license.employee_id', '=', 'hrm_employees.id')
    //             ->where('hrm_attach_license.dex', '<=', $reminderDate)
    //             ->where('hrm_attach_license.dex', '>=', now()) // Ensure license is not already expired
    //             ->select(
    //                 'hrm_employees.name as employee_name',
    //                 'hrm_employees.email as employee_email',
    //                 'hrm_attach_license.dex as expiry_date'
    //             )
    //             ->get();

    //         // Debugging: Print fetched employees and their expiry dates
    //         $this->info("Fetched Employees for Reminder Period {$license->reminder_period} days:");
    //         foreach ($expiringLicenses as $expiringLicense) {
    //             $this->info("Employee Name: {$expiringLicense->employee_name}, Email: {$expiringLicense->employee_email}, Expiry Date: {$expiringLicense->expiry_date}");
    //         }

    //         foreach ($expiringLicenses as $expiringLicense) {
    //             // Replace placeholders in email body with actual data
    //             $emailBody = str_replace(
    //                 ['(Employee Name)', '(license_name)', '(expiry_date)'],
    //                 [$expiringLicense->employee_name, $license->type, $expiringLicense->expiry_date],
    //                 $license->email_body
    //             );

    //             // Remove HTML tags from email body
    //             $emailBody = strip_tags($emailBody);

    //             // Debugging: Print email body
    //             $this->info("Email Body for {$expiringLicense->employee_email}:");
    //             $this->info($emailBody);

    //             // Send email to the employee
    //             Mail::to($expiringLicense->employee_email)->queue(new LicenseReminderMail([
    //                 'email_subject' => $license->email_subject,
    //                 'email_body' => $emailBody,
    //             ]));
    //         }
    //     }

    //     $this->info('License reminders sent successfully.');
    // }
    // public function handle()
    // { 
    //     // Fetch all active license approvals
    //     $licenseApprovals = LicenseApprovalEmailNotifi::where('disabled', false)->get();

    //     foreach ($licenseApprovals as $license) {
    //         // Calculate the expiry date range based on reminder period
    //         $reminderDate = now()->addDays($license->reminder_period);

    //         // Debugging: Print reminder period and calculated reminder date
    //         // $this->info("Reminder Period: {$license->reminder_period} days");
    //         // $this->info("Reminder Date: {$reminderDate}");

    //         // Fetch employees whose licenses are expiring within the reminder period
    //         $expiringLicenses = DB::table('hrm_attach_license')
    //             ->join('hrm_employees', 'hrm_attach_license.employee_id', '=', 'hrm_employees.id')
    //             ->where('hrm_attach_license.dex', '<=', $reminderDate)
    //             ->where('hrm_attach_license.dex', '>=', now()) // Ensure license is not already expired
    //             ->select(
    //                 'hrm_employees.name as employee_name',
    //                 'hrm_employees.email as employee_email',
    //                 'hrm_attach_license.dex as expiry_date'
    //             )
    //             ->get();

    //         // Debugging: Print fetched employees and their expiry dates
    //         // $this->info("Fetched Employees for Reminder Period {$license->reminder_period} days:");
    //         // foreach ($expiringLicenses as $expiringLicense) {
    //         //     $this->info("Employee Name: {$expiringLicense->employee_name}, Email: {$expiringLicense->employee_email}, Expiry Date: {$expiringLicense->expiry_date}");
    //         // }

    //         // Send emails to employees fetched from hrm_attach_license
    //         foreach ($expiringLicenses as $expiringLicense) {
    //             // Replace placeholders in email body with actual data
    //             $emailBody = str_replace(
    //                 ['(Employee Name)', '(license_name)', '(expiry_date)'],
    //                 [$expiringLicense->employee_name, $license->type, $expiringLicense->expiry_date],
    //                 $license->email_body
    //             );

    //             // Remove HTML tags from email body
    //             $emailBody = strip_tags($emailBody);

    //             // Debugging: Print email body
    //             // $this->info("Email Body for {$expiringLicense->employee_email}:");
    //             // $this->info($emailBody);

    //             // Send email to the employee
    //             // Mail::to($expiringLicense->employee_email)->queue(new LicenseReminderMail([
    //             //     'email_subject' => $license->email_subject,
    //             //     'email_body' => $emailBody,
    //             // ]));
    //             Mail::to($expiringLicense->employee_email)->queue(
    //                 (new LicenseReminderMail([
    //                     'email_subject' => $license->email_subject,
    //                     'email_body' => $emailBody,
    //                 ]))->onQueue('license-reminders')
    //             );
    //         }

    //         // Send emails to email_addresses from license_approval_email_notifis
    //         $emails = explode(';', $license->email_addresses);
    //         foreach ($emails as $email) {
    //             // Replace placeholders in email body with actual data
    //             $emailBody = str_replace(
    //                 ['(Employee Name)', '(license_name)', '(expiry_date)'],
    //                 ['Recipient', $license->type, $reminderDate], // Use generic data for email_addresses
    //                 $license->email_body
    //             );

    //             // Remove HTML tags from email body
    //             $emailBody = strip_tags($emailBody);

    //             // Debugging: Print email body
    //             // $this->info("Email Body for {$email}:");
    //             // $this->info($emailBody);

    //             // Send email to the recipient
    //             // Mail::to($email)->queue(new LicenseReminderMail([
    //             //     'email_subject' => $license->email_subject,
    //             //     'email_body' => $emailBody,
    //             // ]));
    //             Mail::to($email)->queue(
    //                 (new LicenseReminderMail([
    //                     'email_subject' => $license->email_subject,
    //                     'email_body' => $emailBody,
    //                 ]))->onQueue('license-reminders')
    //             );
    //         }
    //     }

    //     $this->info('License reminders sent successfully.');
    // }

    public function handle()
    {
        $this->info("Starting license reminder job...");
        //Log::info("Starting license reminder job...");

        $licenseApprovals = LicenseApprovalEmailNotifi::where('disabled', false)->get();
        $this->info("Found {$licenseApprovals->count()} active license approval configs.");
        //Log::info("Found {$licenseApprovals->count()} active license approval configs.");

        foreach ($licenseApprovals as $license) {
            $reminderStart = now()->toDateString(); // '2025-05-12'
            $reminderEnd = now()->addDays($license->reminder_period)->toDateString(); // '2025-05-19'

            $this->info("Processing license type: {$license->type}");
            $this->info("Reminder Period: {$license->reminder_period} days");
            $this->info("Reminder Range: From {$reminderStart} To {$reminderEnd}");

            //Log::info("Processing license type: {$license->type}");
            //Log::info("Reminder range: {$reminderStart} to {$reminderEnd}");

            $expiringLicenses = DB::table('hrm_attach_license')
                ->join('hrm_employees', 'hrm_attach_license.employee_id', '=', 'hrm_employees.id')
                ->join('license_approvals', 'hrm_attach_license.license_id', '=', 'license_approvals.id')
                ->whereBetween(DB::raw("STR_TO_DATE(hrm_attach_license.dex, '%d-%b-%Y')"), [$reminderStart, $reminderEnd])
                ->select(
                    'hrm_attach_license.employee_id',
                    'hrm_employees.name as employee_name',
                    'hrm_employees.email as employee_email',
                    'hrm_attach_license.dex as expiry_date',
                    'license_approvals.name as license_name'
                )
                ->get();

            $this->info("Found {$expiringLicenses->count()} licenses expiring within the reminder period.");
            //Log::info("Found {$expiringLicenses->count()} expiring licenses for {$license->type}");

            foreach ($expiringLicenses as $expiringLicense) {
                $alreadySent = LicenseReminderLog::where([
                    ['employee_id', $expiringLicense->employee_id],
                    ['license_id', $license->id],
                    ['expiry_date', \Carbon\Carbon::createFromFormat('d-M-Y', $expiringLicense->expiry_date)->toDateString(),],
                ])->exists();

                if ($license->daily_reminder || !$alreadySent) {
                    $this->info("daily");

                    // Replace placeholders and send email
                    $emailBody = str_replace(
                        ['(Employee Name)', '(license_name)', '(expiry_date)'],
                        [$expiringLicense->employee_name, $expiringLicense->license_name, $expiringLicense->expiry_date],
                        $license->email_body
                    );
                    $emailBody = strip_tags($emailBody);
                    $notificationBody = "Your license {$expiringLicense->license_name} is expiring on {$expiringLicense->expiry_date}." . PHP_EOL .
                        "Kindly, Renew your license to avoid any issue.";

                    Mail::to($expiringLicense->employee_email)->queue(
                        (new LicenseReminderMail([
                            'email_subject' => $license->email_subject,
                            'email_body' => $emailBody,
                        ]))->onQueue('license-reminders')
                    );
                    $employee_id = Employee::where('id', $expiringLicense->employee_id)->first();
                    $user = User::where('id', $employee_id->user_id)->first();
                    $device_token = $user->fcm_token;
                    $this->info("{$user->name}");

                    $response = $this->firebaseService->sendNotification('License Expiry', $notificationBody, $device_token);
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'License Expiry',
                        'notification' => $notificationBody,
                        'url' =>  url('/hr/profileview/' . encrypt($employee_id->id)) . '#license-approvals',
                        'document' => null,
                    ]);
                    // Email to additional recipients
                    $emails = explode(';', $license->email_addresses);
                    foreach ($emails as $email) {
                        $emailBody = str_replace(
                            ['(Employee Name)', '(license_name)', '(expiry_date)'],
                            ['Recipient', $expiringLicense->license_name, $reminderEnd],
                            $license->email_body
                        );
                        $emailBody = strip_tags($emailBody);

                        $this->info("Sending email to CC recipient: {$email}");
                        //Log::info("Sending CC email to: {$email}");

                        Mail::to($email)->queue(
                            (new LicenseReminderMail([
                                'email_subject' => $license->email_subject,
                                'email_body' => $emailBody,
                            ]))->onQueue('license-reminders')
                        );
                    }
                }
                // Log only if not daily
                if (!$license->daily_reminder && !$alreadySent) {
                    $this->info("not daily");

                    LicenseReminderLog::create([
                        'employee_id' => $expiringLicense->employee_id,
                        'license_id' => $license->id,
                        'expiry_date' => \Carbon\Carbon::createFromFormat('d-M-Y', $expiringLicense->expiry_date)->toDateString(),
                    ]);
                    $employee_id = Employee::where('id', $expiringLicense->employee_id)->first();
                    $user = User::where('id', $employee_id->user_id)->first();
                    $device_token = $user->fcm_token;

                    $response = $this->firebaseService->sendNotification('License Expiry', $notificationBody, $device_token);
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'License Expiry',
                        'notification' => $notificationBody,
                        'url' =>  url('/hr/profileview/' . encrypt($employee_id->id)) . '#license-approvals',
                        'document' => null,
                    ]);
                    // Email to additional recipients
                    $emails = explode(';', $license->email_addresses);
                    foreach ($emails as $email) {
                        $emailBody = str_replace(
                            ['(Employee Name)', '(license_name)', '(expiry_date)'],
                            ['Recipient', $expiringLicense->license_name, $reminderEnd],
                            $license->email_body
                        );
                        $emailBody = strip_tags($emailBody);

                        $this->info("Sending email to CC recipient: {$email}");
                        //Log::info("Sending CC email to: {$email}");

                        Mail::to($email)->queue(
                            (new LicenseReminderMail([
                                'email_subject' => $license->email_subject,
                                'email_body' => $emailBody,
                            ]))->onQueue('license-reminders')
                        );
                    }
                }

                $this->info('License reminders sent successfully.');
                //Log::info('License reminders sent successfully.');
            }
        }
    }
}
