<?php

namespace App\Console\Commands;

use App\Models\Admin\Messages;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\Admin\IMAPMsgs;

class ParseImapSkippedMessage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:parse-imap-skipped-message';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will parse the skipped message from the IMAP server by provided ID.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today              = Carbon::today()->toDateString();
        $imapMessages       = IMAPMsgs::where(function($query) {
                                $query->where('message_type', 'PSM')
                                    ->orWhere('message_type', 'PTM')
                                    ->orWhere('message_type', 'TPM')
                                    ->orWhere('message_type', 'LIR');
        }                   )->whereDate('created_at', $today)->get();
        $existingMessageIds = Messages::whereIn('message_id', $imapMessages->pluck('id'))->pluck('message_id')->toArray();
        $filteredMessages   = $imapMessages->filter(function ($imapMessage) use ($existingMessageIds) {
            return !in_array($imapMessage->id, $existingMessageIds);
        });

        foreach ($filteredMessages as $message) {
            //$this->info($message->message_type.' - '.$message->id);
            $flight_message = Messages::where('message_id', $message->id)->count();
            if($flight_message === 0) {
                createFlightSchedule($message);
            }
        }
    }
}
