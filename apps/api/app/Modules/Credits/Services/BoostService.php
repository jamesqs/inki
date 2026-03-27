<?php

namespace App\Modules\Credits\Services;

use App\Models\User;
use App\Modules\Credits\Models\EstateBoost;
use App\Modules\Estates\Models\Estate;
use Illuminate\Support\Facades\Log;

class BoostService
{
    public function __construct(
        private CreditService $creditService,
    ) {}

    public function createBoost(Estate $estate, User $user, int $dailyBid, ?string $startsAt = null, ?string $endsAt = null): EstateBoost
    {
        $scheduledStart = $startsAt ? \Carbon\Carbon::parse($startsAt) : null;
        $isScheduled = $scheduledStart && $scheduledStart->isAfter(now()->startOfDay());

        if (!$isScheduled) {
            // Deactivate any existing active boost on this estate
            EstateBoost::where('estate_id', $estate->id)
                ->active()
                ->update(['status' => 'ended', 'ends_at' => now()]);
        }

        return EstateBoost::create([
            'estate_id' => $estate->id,
            'user_id' => $user->id,
            'daily_bid' => $dailyBid,
            'starts_at' => $isScheduled ? $scheduledStart : now(),
            'ends_at' => $endsAt ? \Carbon\Carbon::parse($endsAt)->endOfDay() : null,
            'status' => $isScheduled ? 'scheduled' : 'active',
        ]);
    }

    public function updateBid(EstateBoost $boost, int $newDailyBid): EstateBoost
    {
        $boost->update(['daily_bid' => $newDailyBid]);
        return $boost;
    }

    public function pauseBoost(EstateBoost $boost): EstateBoost
    {
        $boost->update(['status' => 'paused']);
        return $boost;
    }

    public function resumeBoost(EstateBoost $boost): EstateBoost
    {
        $boost->update(['status' => 'active']);
        return $boost;
    }

    public function stopBoost(EstateBoost $boost): EstateBoost
    {
        $boost->update(['status' => 'ended', 'ends_at' => now()]);
        return $boost;
    }

    public function chargeDailyBoosts(): array
    {
        $charged = 0;
        $depleted = 0;
        $totalCredits = 0;
        $activated = 0;
        $expired = 0;

        // Activate scheduled boosts whose start date has arrived
        $scheduledBoosts = EstateBoost::scheduled()
            ->where('starts_at', '<=', now())
            ->get();

        foreach ($scheduledBoosts as $boost) {
            // Deactivate any existing active boost on this estate
            EstateBoost::where('estate_id', $boost->estate_id)
                ->where('id', '!=', $boost->id)
                ->active()
                ->update(['status' => 'ended', 'ends_at' => now()]);

            $boost->update(['status' => 'active']);
            $activated++;
        }

        // Charge active boosts
        $boosts = EstateBoost::active()
            ->with(['user', 'estate'])
            ->get();

        foreach ($boosts as $boost) {
            // Check end date
            if ($boost->ends_at && $boost->ends_at->isPast()) {
                $boost->update(['status' => 'ended']);
                $expired++;

                if ($boost->user && $boost->user->company_id) {
                    \App\Models\FeedItem::createEvent('boost_ended', $boost->user->company_id, $boost->user_id, $boost->estate_id);
                    \App\Models\Notification::send(
                        $boost->user_id,
                        'boost_ended',
                        'Kiemelés lejárt',
                        ($boost->estate->name ?? 'Ingatlan') . ' kiemelése lejárt.',
                        null,
                        ['estate_id' => $boost->estate_id, 'boost_id' => $boost->id],
                    );
                }
                continue;
            }

            try {
                $this->creditService->deductCredits(
                    $boost->user,
                    $boost->daily_bid,
                    'boost_charge',
                    'Kiemelés: ' . ($boost->estate->name ?: 'Ingatlan #' . $boost->estate_id),
                    $boost,
                );
                $charged++;
                $totalCredits += $boost->daily_bid;
            } catch (\Exception $e) {
                $boost->update(['status' => 'depleted']);
                $depleted++;
                Log::info("Boost #{$boost->id} depleted — user #{$boost->user_id} has insufficient credits.");

                if ($boost->user && $boost->user->company_id) {
                    \App\Models\FeedItem::createEvent('boost_ended', $boost->user->company_id, $boost->user_id, $boost->estate_id, [
                        'reason' => 'depleted',
                    ]);
                    \App\Models\Notification::send(
                        $boost->user_id,
                        'boost_depleted',
                        'Kiemelés leállt — nincs elég kredit',
                        ($boost->estate->name ?? 'Ingatlan') . ' kiemelése leállt, mert elfogyott a kredit.',
                        null,
                        ['estate_id' => $boost->estate_id, 'boost_id' => $boost->id],
                    );
                }
            }
        }

        return [
            'charged' => $charged,
            'depleted' => $depleted,
            'activated' => $activated,
            'expired' => $expired,
            'total_credits' => $totalCredits,
        ];
    }
}
