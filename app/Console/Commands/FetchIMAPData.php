<?php

namespace App\Console\Commands;

use App\libraries\MVTMessageParser;
use App\Models\Admin\Aircraft;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\Admin\FlightSchedule;
use App\Models\Admin\Messages;
use App\Models\AircraftRegistrationPrefix;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Webklex\IMAP\Commands\ImapIdleCommand;
use Webklex\PHPIMAP\Message;
use App\Models\Admin\IMAPMsgs;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class FetchIMAPData extends ImapIdleCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-imap-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Custom Command for fetch emails using IMAP connection';

    /**
     * Holds the account information
     *
     * @var string|array $account
     */
    protected $account = "default";

    /**
     * Callback used for the idle command and triggered for every new received message
     * @param Message $message
     */
    public function onNewMessage(Message $message)
    {
        $message_body       = $message->getTextBody() ?: $message->getHTMLBody();
        $message_body       = trim($message_body);
        $message_received   = trim($message->getDate());
        // if($message?->getHeader()?->delivery_date) {
        //     $message_datetime = trim($message->getHeader()->delivery_date);
        // }
        $message_id         = trim($message->getUid());
        $message_subject    = trim($message->getSubject());
        $message_source     = trim($message->getFrom()[0]->mail);
        // $message_received   = Carbon::parse($message_datetime)->setTimezone('UTC')->toDateTimeString();
        $attachments        = $message->getAttachments();

        // \Log::info("FetchIMAPData  ".$message->getDate()." ".$message_subject);

        if ($attachments->count() > 0) {
            foreach ($attachments as $attachment) {
                try {
                    // Get the attachment content and filename
                    $attachmentContent = $attachment->getContent();
                    $attachmentName = $attachment->getName();

                    // Define the directory path in the public folder
                    $directory = public_path('attachments');

                    // Create the directory if it doesn't exist
                    if (!File::exists($directory)) {
                        File::makeDirectory($directory, 0755, true);
                    }

                    // Generate a unique filename to avoid conflicts
                    $uniqueFileName = uniqid() . '_' . $attachmentName;

                    // Save the attachment to the public directory
                    $filePath = $directory . '/' . $uniqueFileName;
                    file_put_contents($filePath, $attachmentContent);

                    // Optionally, you can store the file path in the database or perform other actions
                    // For example:
                    // Attachment::create([
                    //     'message_id' => $message_id,
                    //     'file_path' => 'attachments/' . $uniqueFileName,
                    //     'file_name' => $attachmentName,
                    // ]);

                    // Log::info("Attachment saved successfully: " . $uniqueFileName);
                } catch (\Exception $e) {
                    // Log the error
                    // Log::error("Failed to save attachment: " . $e->getMessage());

                    // Optionally, you can handle the error further (e.g., notify the admin)
                }
            }
        }

        if (($attachments->count() > 0) && $attachments[0]->getContentType() === "text/plain") {
            $attachment_body =  $attachments[0]->getContent(). "\n\n" . $message_body;
            $message_body    = trim($attachment_body);
        }
        $message_body       = str_replace(["<br />","<br>","<br/>"], ["\n","\n","\n"], $message_body);
        $message_body       = strip_tags($message_body);

        if ($message_body) {
            $message_type   = IMAPMsgs::getMsgType($message_body);
            if (empty($message_type)) {
                $message_type = Str::before($message_body, "\n");
            }

            if (IMAPMsgs::where(['message' => $message_body])->count() == 0) {
                $new_message = IMAPMsgs::create([
                    'message_type'      => trim($message_type),
                    'message_no'        => $message_id,
                    'message'           => utf8_encode($message_body),
                    'source'            => $message_source,
                    'subject'           => $message_subject,
                    'attachment'        => "",
                    'received_datetime' => $message_received,
                    'created_at'        => Carbon::now()->toDateTimeString(),
                    'updated_at'        => Carbon::now()->toDateTimeString()
                ]);
                //$this->info("Message# {$message_id} saved with type {$message_type}");
                /*
                 * ==========================================
                 * Creating Flight Schedule for new Message
                 * ==========================================
                 * */
                createFlightSchedule($new_message);
            }else{
                //$this->info("Message# {$message_id} skipped with type {$message_type} since it's a duplicate record.");
            }
        }
        return Command::SUCCESS;
    }
}
