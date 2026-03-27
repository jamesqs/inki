<?php

namespace App\Console\Commands;

use App\Services\NewsletterAutomationService;
use Illuminate\Console\Command;

class ProcessNewsletterAutomations extends Command
{
    protected $signature = 'newsletters:process-automations';
    protected $description = 'Process pending newsletter automations';

    public function handle(NewsletterAutomationService $service): int
    {
        $this->info('Processing pending automations...');

        $result = $service->processPending();

        $this->info("Sent: {$result['sent']}, Failed: {$result['failed']}");

        return self::SUCCESS;
    }
}
