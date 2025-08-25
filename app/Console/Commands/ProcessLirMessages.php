<?php

namespace App\Console\Commands;

use App\Jobs\ProcessLirMessageJob;
use App\Models\Admin\Messages;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessLirMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lir:process {--limit= : Limit the number of messages to process} {--dry-run : Show what would be processed without actually processing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process all LIR messages stored in the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting LIR message processing...');

        try {
            // Build the query to get LIR messages
            $query = Messages::where('message_type', 'LIR');

            // Apply limit if specified
            $limit = $this->option('limit');
            if ($limit) {
                $query->limit((int) $limit);
            }

            $messages = $query->get();

            if ($messages->isEmpty()) {
                $this->warn('No LIR messages found to process.');
                return 0;
            }

            $this->info("Found {$messages->count()} LIR message(s) to process.");

            if ($this->option('dry-run')) {
                $this->info('DRY RUN MODE - No actual processing will occur.');
                $this->table(
                    ['ID', 'Flight ID', 'Received Date', 'Subject'],
                    $messages->map(function ($message) {
                        return [
                            $message->id,
                            $message->flight_id ?? 'N/A',
                            $message->received_datetime,
                            $message->subject ?? 'N/A'
                        ];
                    })->toArray()
                );
                return 0;
            }

            $bar = $this->output->createProgressBar($messages->count());
            $bar->start();

            $processedCount = 0;
            $errorCount = 0;

            foreach ($messages as $message) {
                try {
                    ProcessLirMessageJob::dispatch($message)->onQueue('process-lir-messages');
                    $processedCount++;
                } catch (\Exception $e) {
                    $errorCount++;
                    Log::error('Failed to dispatch LIR processing job', [
                        'message_id' => $message->id,
                        'error' => $e->getMessage()
                    ]);
                    $this->error("Error processing message ID {$message->id}: {$e->getMessage()}");
                }

                $bar->advance();
            }

            $bar->finish();
            $this->newLine(2);

            $this->info("Processing completed!");
            $this->info("Successfully queued: {$processedCount} message(s)");
            
            if ($errorCount > 0) {
                $this->error("Failed to queue: {$errorCount} message(s)");
            }

            Log::info('LIR message processing command completed', [
                'total_messages' => $messages->count(),
                'processed_count' => $processedCount,
                'error_count' => $errorCount
            ]);

            return 0;

        } catch (\Exception $e) {
            $this->error("Command failed: {$e->getMessage()}");
            Log::error('LIR message processing command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }
}
