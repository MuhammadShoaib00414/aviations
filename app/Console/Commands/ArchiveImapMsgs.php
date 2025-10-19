<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ArchiveImapMsgs extends Command
{
    protected $signature = 'imap:archive 
                            {--chunk=2000 : Number of records per chunk for low memory usage}';

    protected $description = 'Move imap_msgs older than 3 days to imap_msg_archives safely';

    public function handle()
    {
        $threshold = Carbon::now()->subDays(3)->startOfDay();
        $chunkSize = (int) $this->option('chunk');

        $this->info("Archiving IMAP messages older than {$threshold->toDateTimeString()}...");

        $total = DB::table('imap_msgs')
            ->where('created_at', '<', $threshold)
            ->count();

        if ($total === 0) {
            $this->info('✅ No old records found to archive.');
            return 0;
        }

        $this->info("Found {$total} records to archive.");
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        DB::table('imap_msgs')
            ->where('created_at', '<', $threshold)
            ->orderBy('id')
            ->chunkById($chunkSize, function ($rows) use ($bar) {
                $archiveRows = [];
                $ids = [];

                foreach ($rows as $row) {
                    $ids[] = $row->id;
                    $archiveRows[] = [
                        'imap_msg_id' => $row->id,
                        'merge_message_id' => $row->merge_message_id,
                        'message_type' => $row->message_type,
                        'message_no' => $row->message_no,
                        'message' => $row->message,
                        'subject' => $row->subject,
                        'source' => $row->source,
                        'attachment' => $row->attachment,
                        'received_datetime' => $row->received_datetime,
                        'is_manual' => $row->is_manual,
                        'im_created_at' => $row->created_at,
                    ];
                }

                DB::transaction(function () use ($archiveRows, $ids) {
                    DB::table('imap_msg_archives')->insert($archiveRows);
                    DB::table('imap_msgs')->whereIn('id', $ids)->delete();
                });

                $bar->advance(count($rows));
            });

        $bar->finish();
        $this->newLine(2);
        $this->info("✅ Archiving completed successfully.");

        return 0;
    }
}
