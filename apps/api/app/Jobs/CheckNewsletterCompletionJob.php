<?php

namespace App\Jobs;

use App\Models\Newsletter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CheckNewsletterCompletionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Newsletter $newsletter
    ) {}

    public function handle(): void
    {
        // Refresh the newsletter to get latest counts
        $this->newsletter->refresh();

        if ($this->newsletter->status !== 'sending') {
            return;
        }

        $totalProcessed = $this->newsletter->sent_count + $this->newsletter->failed_count;
        $expectedTotal = $this->newsletter->recipients_count;

        Log::info('Checking newsletter completion', [
            'newsletter_id' => $this->newsletter->id,
            'processed' => $totalProcessed,
            'expected' => $expectedTotal,
        ]);

        // If all processed or at least some sent, mark as complete
        if ($totalProcessed >= $expectedTotal || $this->newsletter->sent_count > 0) {
            if ($this->newsletter->sent_count > 0) {
                $this->newsletter->markAsSent();
            } else {
                $this->newsletter->markAsFailed();
            }
        } else {
            // Re-check in 5 minutes if still not complete
            self::dispatch($this->newsletter)
                ->delay(now()->addMinutes(5))
                ->onQueue('newsletters');
        }
    }
}
