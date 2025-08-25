<?php

namespace App\Jobs;

use App\Models\Admin\Messages;
use App\Models\LirMessage;
use App\Models\LirCompartment;
use App\Services\LirParserService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessLirMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $message;

    /**
     * Create a new job instance.
     *
     * @param Messages $message
     */
    public function __construct(Messages $message)
    {
        $this->message = $message;
    }

    /**
     * Execute the job.
     *
     * @param LirParserService $parserService
     * @return void
     */
    public function handle(LirParserService $parserService)
    {
        try {
            Log::info('Processing LIR message', ['message_id' => $this->message->id]);

            // Parse the LIR message
            $parsed = $parserService->parse($this->message->message);

            // Create or update the LIR message record
            $lirMessage = LirMessage::updateOrCreate(
                [
                    'flight_id' => $this->message->flight_id,
                    'flight_no' => $parsed['message']['flight_no'],
                    'date' => $parsed['message']['date'],
                ],
                $parsed['message']
            );

            // Delete existing compartments for this LIR message
            LirCompartment::where('lir_id', $lirMessage->id)->delete();

            // Create compartment records
            foreach ($parsed['compartments'] as $compartmentData) {
                $compartmentData['lir_id'] = $lirMessage->id;
                LirCompartment::create($compartmentData);
            }

            Log::info('Successfully processed LIR message', [
                'message_id' => $this->message->id,
                'lir_message_id' => $lirMessage->id,
                'compartments_count' => count($parsed['compartments'])
            ]);

        } catch (\Exception $e) {
            Log::error('Error processing LIR message', [
                'message_id' => $this->message->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }
}
