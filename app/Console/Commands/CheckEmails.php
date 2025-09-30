<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\HRM\Employee;
use Smalot\PdfParser\Parser;
use Illuminate\Console\Command;
use Webklex\IMAP\Facades\Client;
use App\Models\HRM\AttachLicense;
use App\Models\LicenseLog;
use Illuminate\Support\Facades\Log;
use App\Models\Admin\LicenseApproval;

class CheckEmails extends Command
{
    protected $signature = 'email:check';
    protected $description = 'Check IONOS email for new messages and extract PDF data';

    public function handle()
    {

        $this->info("Starting email check...");
        $client = Client::account('ionos');

        $client->connect();


        $folder = $client->getFolder('INBOX');

        $messages = $folder->query()->unseen()->limit(50)->get(); // optional: limit for safer testing

//        $messages = $folder->query()->seen()->limit(50)->get();

        foreach ($messages as $index => $message) {
            $body = $message->getTextBody();


            if (!$body) {
                continue;
            }
             $lines = explode("\n", trim($body));
             $name = trim($lines[0]) ?? 'Name not found';
             $this->info("Name from email: " . $name);
             preg_match('/Name:\s*(.*)/i', $body, $matches);
             $name = $matches[1] ?? 'Name not found';
             $this->info("Extracted Name: " . $name);

            foreach ($message->getAttachments() as $attachment) {
                $filename = uniqid() . '_' . $attachment->getName();

                if (str_ends_with($filename, '.pdf')) {
                    $saveDir = public_path('uploads/attach-license-document');

                    // ✅ Make sure the directory exists
                    if (!file_exists($saveDir)) {
                        mkdir($saveDir, 0775, true);
                    }

                    // ✅ Save the file correctly
                    $attachment->save($saveDir, $filename);

                    $fullPath = $saveDir . DIRECTORY_SEPARATOR . $filename;

                    // ✅ Optional: read or parse the file
                    if (file_exists($fullPath)) {
                        $content = file_get_contents($fullPath);
                        // Process PDF content here
                    }


                    try {


                        $parser = new Parser();
                        $pdf = $parser->parseFile($fullPath);
                        $text = $pdf->getText();

                        // Get all lines to work with positions
                        $lines = explode("\n", trim($text));

                        // Skip the first line ("CERTIFICATE")
                        $name = trim($lines[1] ?? 'Not found');

                        // // Extract DOB
                        // preg_match('/Born\s+(\d{2}\s+[A-Z]{3}\s+\d{4})/i', $text, $match);
                        // $dob = $match[1] ?? 'Not found';

                        // Extract DOB from PDF (e.g. "29 JUL 1979")
                        preg_match('/Born\s+(\d{2}\s+[A-Z]{3}\s+\d{4})/i', $text, $match);
                        $dobRaw = $match[1] ?? null;
                        $dob = null;

                        if ($dobRaw) {
                            try {
                                $dob = \Carbon\Carbon::createFromFormat('d M Y', $dobRaw)->format('Y-m-d');
                            } catch (\Exception $e) {
                                $this->error("Failed to parse DOB: $dobRaw");
                            }
                        }
                        // Extract Course Name
                        preg_match('/course\s+(.*?)\n/i', $text, $match);
                        $course = trim($match[1] ?? 'Not found');




                        // Extract Completion Date
                        preg_match('/on\s+(\d{2}\s+[A-Z]{3}\s+\d{4})/i', $text, $match);
                        if (isset($match[1])) {
                            $date = \DateTime::createFromFormat('d M Y', $match[1]);
                            $completionDate = $date ? $date->format('Y-m-d') : 'Not found'; // ✅ formatted as 2024-12-07
                        } else {
                            $completionDate = 'Not found';
                        }


                        // // Attempt 1: Check if text mentions "valid for X months"
                        // preg_match('/valid for (\d+)\s*months/i', $text, $match);
                        // if (isset($match[1]) && $completionDate !== 'Not found') {
                        //     $months = (int)$match[1];
                        //     $date = \DateTime::createFromFormat('d M Y', $completionDate);
                        //     if ($date) {
                        //         $date->modify("+$months months");
                        //         $expiryDate = $date->format('d M Y');
                        //     }
                        // } else {
                        //     // Attempt 2: Check if it says "valid until <date>"
                        //     preg_match('/valid (?:until|until:)?\s*(\d{2}\s+[A-Z]{3}\s+\d{4})/i', $text, $match);
                        //     if (isset($match[1])) {
                        //         $expiryDate = $match[1];
                        //     } else {
                        //         $expiryDate = 'Not found';
                        //     }
                        // }

                        $expiryDate = null; // ✅ Set default to prevent "undefined" error

                        // Attempt 1: Check if text mentions "valid for X months"
                        preg_match('/valid for (\d+)\s*months/i', $text, $match);
                        if (isset($match[1]) && $completionDate !== 'Not found') {
                            $months = (int)$match[1];
                            $date = \DateTime::createFromFormat('Y-m-d', $completionDate); // notice: use correct format
                            if ($date) {
                                $date->modify("+$months months");
                                $expiryDate = $date->format('Y-m-d');
                            }
                        } else {
                            // Attempt 2: Check if it says "valid until <date>"
                            preg_match('/valid (?:until|until:)?\s*(\d{2}\s+[A-Z]{3}\s+\d{4})/i', $text, $match);
                            if (isset($match[1])) {
                                $date = \DateTime::createFromFormat('d M Y', $match[1]);
                                $expiryDate = $date ? $date->format('Y-m-d') : 'Not found';
                            }
                        }
                        // Extract Final Points
                        preg_match('/final points\s+(\d+)/i', $text, $match);
                        $points = $match[1] ?? 'Not found';

                        // // Output everything
//                         $this->info("Name: $name");
//                         $this->info("DOB: $dob");
//                         $this->info("Course: $course");
//                         $this->info("Completed on: $completionDate");
//                         $this->info("Expiry Date: $expiryDate");
//                         $this->info("Points: $points");



                        // 1. Get or create License
                        $license = LicenseApproval::firstOrCreate(
                            ['name' => $course],
                            [
                                'type' => '0',
                                'require_position' => '0',
                                'require_service' => '0',
                                'notification' => '0'
                            ]
                        );


                        // 2. Find matching user
                        $user = Employee::where('name', $name)
                            ->where('dob', $dob)
                            ->first();

                        $employeeName = $name;
                        $status = 'Not Attached';
                        $reason = 'User not found';
//                        $licenseId = $license->id;



                        if ($user) {

                            $employeeName = $user->name;
                            $status = 'Attached';
                            $reason = 'User found';

                            $alreadyAttached = AttachLicense::where('employee_id', $user->id)
                                ->where('license_id', $license->id)
                                ->exists();

                            if (!$alreadyAttached) {
                                AttachLicense::create([
                                    'employee_id' => $user->id,
                                    'license_id' => $license->id,
                                    'dex' => $completionDate,
                                    'doi' => $expiryDate,
                                    'document' => $filename,
                                    // add more fields if needed like issue_date, expiry_date, etc.
                                ]);

                            } else {
                                $this->info("License already attached to user.");
                            }
                        }

//                        else {
//                            $this->warn("User not found with name: $name and DOB: $dob");
//                        }

                        // 3. Insert into license_logs

                        LicenseLog::updateOrCreate(
                            [
                                'employee_name' => $employeeName,
                                'dob'           => $dob,
                                'license'       => $course,
                            ],
                            [
                                'date'        => now()->format('Y-m-d'),
                                'attachment'  => $filename,
                                'issue_date'  => $completionDate,
                                'expiry_date' => $expiryDate ?: null,
                                'type'        => '0',
                                'status'      => $status,
                                'reason'      => $reason,
                            ]
                        );



                    } catch (\Exception $e) {
                        $this->error("Error parsing PDF: " . $e->getMessage());
                    }
                }
            }
        }

         $this->info("Email check completed.");
    }
}
