<?php

namespace App\Jobs;

use App\Mail\NewsletterEmail;
use App\Models\Newsletter;
use App\Models\NewsletterAnalytic;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendNewsletterJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(
        public Newsletter $newsletter,
        public User $user
    ) {}

    public function handle(): void
    {
        try {
            Mail::to($this->user->email)->send(new NewsletterEmail($this->newsletter, $this->user));

            NewsletterAnalytic::trackSent($this->newsletter, $this->user);

            $this->newsletter->increment('sent_count');
        } catch (\Exception $e) {
            Log::error('Failed to send newsletter', [
                'newsletter_id' => $this->newsletter->id,
                'user_id' => $this->user->id,
                'error' => $e->getMessage(),
            ]);

            $this->newsletter->increment('failed_count');

            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Newsletter job failed permanently', [
            'newsletter_id' => $this->newsletter->id,
            'user_id' => $this->user->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
