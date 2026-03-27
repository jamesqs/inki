<?php

namespace App\Jobs;

use App\Models\Newsletter;
use App\Services\NewsletterService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DispatchNewsletterJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 3600; // 1 hour max

    public function __construct(
        public Newsletter $newsletter
    ) {}

    public function handle(NewsletterService $newsletterService): void
    {
        if (!$this->newsletter->canBeSent()) {
            Log::warning('Newsletter cannot be sent', [
                'newsletter_id' => $this->newsletter->id,
                'status' => $this->newsletter->status,
            ]);
            return;
        }

        $this->newsletter->markAsSending();

        $recipients = $newsletterService->getRecipients($this->newsletter);
        $this->newsletter->update(['recipients_count' => $recipients->count()]);

        Log::info('Dispatching newsletter to recipients', [
            'newsletter_id' => $this->newsletter->id,
            'recipients_count' => $recipients->count(),
        ]);

        // Dispatch individual send jobs with delay to avoid overwhelming mail server
        $delay = 0;
        foreach ($recipients as $user) {
            SendNewsletterJob::dispatch($this->newsletter, $user)
                ->delay(now()->addSeconds($delay))
                ->onQueue('newsletters');

            // Add 1 second delay between each email to prevent rate limiting
            $delay++;
        }

        // Schedule a job to mark as sent after all emails should be processed
        CheckNewsletterCompletionJob::dispatch($this->newsletter)
            ->delay(now()->addSeconds($delay + 60))
            ->onQueue('newsletters');
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Newsletter dispatch failed', [
            'newsletter_id' => $this->newsletter->id,
            'error' => $exception->getMessage(),
        ]);

        $this->newsletter->markAsFailed();
    }
}
