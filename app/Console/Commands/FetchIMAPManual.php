<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Webklex\IMAP\Facades\Client;
use App\Models\Admin\IMAPMsgs;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\RawData;
use App\Jobs\CreateFlightScheduleJob;
use Illuminate\Support\Facades\Mail;
use App\Mail\IMAPMsgFailedMail;

class FetchIMAPManual extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-imap-manual {date} {single?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gets complete data according to provided date from IMAP';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dateArgument = $this->argument('date');
        $single_date  = $this->argument('single');
        // Validate the date format
        if (!$this->validateDateFormat('d.m.Y', $dateArgument)) {
            $this->error('The date format is invalid. Please use "dd.mm.yyyy".');
            return Command::FAILURE;
        }

        $client     = Client::account('default');
        $client->connect();
        $folder     = $client->getFolderByName('INBOX');
        $query      = $folder->query();
        //$query      = $query->whereSubject('');
        if($single_date == true) {
            $messages   = $query->on($dateArgument)->get();
        }else{
            $messages   = $query->since($dateArgument)->get();
        }

        foreach ($messages as $message) {
            try {
                $message_body       = $message->getTextBody() ?: $message->getHTMLBody();
                $attachments        = $message->getAttachments();
                if ($attachments->count() > 0) {
                    if($attachments[0]->getContentType() === "text/plain") {
                        $attachment_body =  $attachments[0]->getContent(). "\n\n" . $message_body;
                        $message_body    = trim($attachment_body);
                    }
                }

                $message_received   = trim($message->getDate()); // 👈 yahan issue hai
                if (empty($message_received) || $message_received === '') {
                    $message_received = null; // safe fallback
                }

                $message_id         = trim($message->getUid());
                $message_subject    = trim($message->getSubject());
                $message_source     = trim($message->getFrom()[0]->mail ?? "");

                $message_body       = str_replace(["<br />","<br>","<br/>"], ["\n","\n","\n"], $message_body);
                $message_body       = strip_tags($message_body);

                if($message_body) {
                    $message_type = IMAPMsgs::getMsgType($message_body);
                    if(empty($message_type)) {
                        $message_type = Str::before($message_body, "\n");
                    }

                    if (IMAPMsgs::where(['message' => $message_body])->count() === 0) {
                        $new_message = IMAPMsgs::create([
                            'message_type'      => trim($message_type),
                            'message_no'        => $message_id,
                            'message'           => utf8_encode($message_body),
                            'source'            => $message_source,
                            'subject'           => $message_subject,
                            'attachment'        => "",
                            'received_datetime' => $message_received, // 👈 null allowed hona chahiye migration me
                            'created_at'        => Carbon::now()->toDateTimeString(),
                            'updated_at'        => Carbon::now()->toDateTimeString(),
                            'is_manual'         => 1,
                            'is_pending'        => 1
                        ]);
                        $this->info("Message# {$message_id} saved with type {$message_type}");

                        CreateFlightScheduleJob::dispatch($new_message)->onQueue('flight-schedule-job');
                    } else {
                        $this->info("Message# {$message_id} skipped with type {$message_type} since it's a duplicate record.");
                    }
                }
            } catch (\Exception $e) {

                Mail::to('osamasavvy@gmail.com')
                    ->send(new IMAPMsgFailedMail($message->getUid()?? ''));

                // error log karo aur loop continue kare
                Log::error("Message processing failed: " . $e->getMessage(), [
                    'message_id' => $message->getUid() ?? null
                ]);
                $this->error("Message# {$message->getUid()} skipped due to error.");
                continue;
            }
        }

        Log::info("Manual Command executed successfully.");
        return Command::SUCCESS;
    }

    /**
     * Validate the format of a date.
     *
     * @param  string  $format
     * @param  string  $date
     * @return bool
     */
    protected function validateDateFormat($format, $date)
    {
        $parsed = date_parse_from_format($format, $date);
        // Check for a correct format and if the date actually exists.
        return $parsed['error_count'] === 0 && $parsed['warning_count'] === 0 && checkdate($parsed['month'], $parsed['day'], $parsed['year']);
    }
}
