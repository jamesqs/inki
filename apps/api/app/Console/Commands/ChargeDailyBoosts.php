<?php

namespace App\Console\Commands;

use App\Modules\Credits\Services\BoostService;
use Illuminate\Console\Command;

class ChargeDailyBoosts extends Command
{
    protected $signature = 'boosts:charge-daily';
    protected $description = 'Charge daily credits for active estate boosts';

    public function handle(BoostService $boostService): int
    {
        $result = $boostService->chargeDailyBoosts();

        $this->info("Boost charging complete:");
        $this->info("  Activated (scheduled): {$result['activated']}");
        $this->info("  Charged: {$result['charged']}");
        $this->info("  Depleted: {$result['depleted']}");
        $this->info("  Expired: {$result['expired']}");
        $this->info("  Total credits: {$result['total_credits']}");

        return Command::SUCCESS;
    }
}
