<?php

namespace App\Console\Commands;

use App\Jobs\DispatchNewsletterJob;
use App\Models\Newsletter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendScheduledNewsletters extends Command
{
    protected $signature = 'newsletters:send-scheduled';
    protected $description = 'Send all scheduled newsletters that are due';

    public function handle(): int
    {
        $newsletters = Newsletter::where('status', 'scheduled')
            ->where('scheduled_at', '<=', now())
            ->get();

        if ($newsletters->isEmpty()) {
            $this->info('No scheduled newsletters to send.');
            return self::SUCCESS;
        }

        $this->info("Found {$newsletters->count()} scheduled newsletter(s) to send.");

        foreach ($newsletters as $newsletter) {
            $this->info("Dispatching newsletter: {$newsletter->title}");

            Log::info('Sending scheduled newsletter', [
                'newsletter_id' => $newsletter->id,
                'scheduled_at' => $newsletter->scheduled_at,
            ]);

            DispatchNewsletterJob::dispatch($newsletter)->onQueue('newsletters');
        }

        $this->info('All scheduled newsletters have been dispatched.');
        return self::SUCCESS;
    }
}
