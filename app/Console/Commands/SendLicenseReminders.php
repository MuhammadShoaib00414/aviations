<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LicenseApprovalEmailNotifi;
use Illuminate\Support\Facades\Mail;
use App\Mail\LicenseReminderMail;
use Illuminate\Support\Facades\DB; // Add this line

class SendLicenseReminders extends Command
{
    protected $signature = 'send:license-reminders';
    protected $description = 'Send license approval reminders based on reminder period';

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
    public function handle()
    { 
        // Fetch all active license approvals
        $licenseApprovals = LicenseApprovalEmailNotifi::where('disabled', false)->get();
    
        foreach ($licenseApprovals as $license) {
            // Calculate the expiry date range based on reminder period
            $reminderDate = now()->addDays($license->reminder_period);
    
            // Debugging: Print reminder period and calculated reminder date
            // $this->info("Reminder Period: {$license->reminder_period} days");
            // $this->info("Reminder Date: {$reminderDate}");
    
            // Fetch employees whose licenses are expiring within the reminder period
            $expiringLicenses = DB::table('hrm_attach_license')
                ->join('hrm_employees', 'hrm_attach_license.employee_id', '=', 'hrm_employees.id')
                ->where('hrm_attach_license.dex', '<=', $reminderDate)
                ->where('hrm_attach_license.dex', '>=', now()) // Ensure license is not already expired
                ->select(
                    'hrm_employees.name as employee_name',
                    'hrm_employees.email as employee_email',
                    'hrm_attach_license.dex as expiry_date'
                )
                ->get();
    
            // Debugging: Print fetched employees and their expiry dates
            // $this->info("Fetched Employees for Reminder Period {$license->reminder_period} days:");
            // foreach ($expiringLicenses as $expiringLicense) {
            //     $this->info("Employee Name: {$expiringLicense->employee_name}, Email: {$expiringLicense->employee_email}, Expiry Date: {$expiringLicense->expiry_date}");
            // }
    
            // Send emails to employees fetched from hrm_attach_license
            foreach ($expiringLicenses as $expiringLicense) {
                // Replace placeholders in email body with actual data
                $emailBody = str_replace(
                    ['(Employee Name)', '(license_name)', '(expiry_date)'],
                    [$expiringLicense->employee_name, $license->type, $expiringLicense->expiry_date],
                    $license->email_body
                );
    
                // Remove HTML tags from email body
                $emailBody = strip_tags($emailBody);
    
                // Debugging: Print email body
                // $this->info("Email Body for {$expiringLicense->employee_email}:");
                // $this->info($emailBody);
    
                // Send email to the employee
                // Mail::to($expiringLicense->employee_email)->queue(new LicenseReminderMail([
                //     'email_subject' => $license->email_subject,
                //     'email_body' => $emailBody,
                // ]));
                Mail::to($expiringLicense->employee_email)->queue(
                    (new LicenseReminderMail([
                        'email_subject' => $license->email_subject,
                        'email_body' => $emailBody,
                    ]))->onQueue('license-reminders')
                );
            }
    
            // Send emails to email_addresses from license_approval_email_notifis
            $emails = explode(';', $license->email_addresses);
            foreach ($emails as $email) {
                // Replace placeholders in email body with actual data
                $emailBody = str_replace(
                    ['(Employee Name)', '(license_name)', '(expiry_date)'],
                    ['Recipient', $license->type, $reminderDate], // Use generic data for email_addresses
                    $license->email_body
                );
    
                // Remove HTML tags from email body
                $emailBody = strip_tags($emailBody);
    
                // Debugging: Print email body
                // $this->info("Email Body for {$email}:");
                // $this->info($emailBody);
    
                // Send email to the recipient
                // Mail::to($email)->queue(new LicenseReminderMail([
                //     'email_subject' => $license->email_subject,
                //     'email_body' => $emailBody,
                // ]));
                Mail::to($email)->queue(
                    (new LicenseReminderMail([
                        'email_subject' => $license->email_subject,
                        'email_body' => $emailBody,
                    ]))->onQueue('license-reminders')
                );
            }
        }
    
        $this->info('License reminders sent successfully.');
    }
}