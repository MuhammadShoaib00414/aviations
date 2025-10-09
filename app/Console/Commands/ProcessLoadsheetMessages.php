<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Messages;
use App\Models\Loadsheet;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessLoadsheetMessageJob;
use Google\Protobuf\Internal\Message;


class ProcessLoadsheetMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loadsheet:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process all LDS messages stored in the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {


        Log::info('LdsParseData function started.');

        // $new_message = IMAPMsgs::where('message_type', 'LDS')
        //     ->whereMonth('created_at', Carbon::now()->month)
        //     ->whereYear('created_at', Carbon::now()->year)
        //     ->get();
        $new_message = IMAPMsgs::where('message_type', 'LDS')
        ->whereDate('created_at', Carbon::today())
        ->get();


    //   dd(count($new_message));
        // dd(count($new_message));
        $this->info('Fetched LDS messages from IMAPMsgs.' . $new_message->count());

        foreach ($new_message as $key => $message) {
            $this->info('Processing LDS message.' . $message->id ?? null);
            ProcessLoadsheetMessageJob::dispatch($message->id)
                ->onQueue('process-loadsheet-messages');
        }

        Log::info('LdsParseData function completed.');
    }

}
