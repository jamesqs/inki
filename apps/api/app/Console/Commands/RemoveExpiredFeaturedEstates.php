<?php

namespace App\Console\Commands;

use App\Modules\Estates\Models\Estate;
use Illuminate\Console\Command;

class RemoveExpiredFeaturedEstates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'estates:remove-expired-featured';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove featured status from expired estates';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = Estate::where('is_featured', true)
            ->whereNotNull('featured_until')
            ->where('featured_until', '<', now())
            ->update([
                'is_featured' => false,
            ]);

        $this->info("Removed featured status from {$count} expired estates.");

        return Command::SUCCESS;
    }
}
