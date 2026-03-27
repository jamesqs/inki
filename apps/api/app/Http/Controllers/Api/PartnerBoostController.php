<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\Credits\Exceptions\InsufficientCreditsException;
use App\Modules\Credits\Models\EstateBoost;
use App\Modules\Credits\Services\BoostService;
use App\Modules\Estates\Models\Estate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartnerBoostController extends Controller
{
    public function __construct(
        private BoostService $boostService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $boosts = EstateBoost::where('user_id', $user->id)
            ->with('estate:id,name,slug,status,photos')
            ->orderByDesc('created_at')
            ->get()

            // Add first photo URL to each boost's estate
            ->map(function ($boost) {
                if ($boost->estate && $boost->estate->photos) {
                    $photos = $boost->estate->photos;
                    $boost->estate->thumbnail = !empty($photos) ? ($photos[0]['url'] ?? null) : null;
                    unset($boost->estate->photos); // Don't send all photos
                }
                return $boost;
            });

        return response()->json($boosts);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'estate_id' => 'required|integer|exists:estates,id',
            'daily_bid' => 'required|integer|min:1',
            'starts_at' => 'nullable|date|after_or_equal:today',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        $user = $request->user();
        $estate = Estate::findOrFail($request->estate_id);

        // Verify company ownership
        if (!$estate->user || $estate->user->company_id !== $user->company_id) {
            return response()->json(['message' => 'Az ingatlan nem tartozik az irodádhoz.'], 403);
        }

        $isScheduled = $request->starts_at && \Carbon\Carbon::parse($request->starts_at)->isAfter(now()->startOfDay());

        // Check if estate already has an active boost (only if starting now)
        if (!$isScheduled) {
            $existingBoost = EstateBoost::where('estate_id', $estate->id)->active()->first();
            if ($existingBoost) {
                return response()->json(['message' => 'Ez az ingatlan már ki van emelve.'], 422);
            }
        }

        // Check if estate already has a scheduled boost
        $existingScheduled = EstateBoost::where('estate_id', $estate->id)->scheduled()->first();
        if ($existingScheduled) {
            return response()->json(['message' => 'Ez az ingatlan már rendelkezik időzített kiemeléssel.'], 422);
        }

        // Check sufficient credits for at least one day
        if ($user->credit_balance < $request->daily_bid) {
            return response()->json([
                'message' => 'Nincs elég kredited. Szükséges: ' . $request->daily_bid . ', elérhető: ' . $user->credit_balance,
            ], 422);
        }

        $boost = $this->boostService->createBoost($estate, $user, $request->daily_bid, $request->starts_at, $request->ends_at);

        // Feed event
        \App\Models\FeedItem::createEvent('boost_started', $user->company_id, $user->id, $estate->id, [
            'daily_bid' => $request->daily_bid,
        ]);

        return response()->json([
            'success' => true,
            'boost' => $boost->load('estate:id,name,slug,status'),
        ], 201);
    }

    public function update(Request $request, int $boostId): JsonResponse
    {
        $request->validate([
            'daily_bid' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        $boost = EstateBoost::where('id', $boostId)->where('user_id', $user->id)->firstOrFail();

        if (!in_array($boost->status, ['active', 'paused'])) {
            return response()->json(['message' => 'Ez a kiemelés már lezárult.'], 422);
        }

        $this->boostService->updateBid($boost, $request->daily_bid);

        return response()->json([
            'success' => true,
            'boost' => $boost->fresh()->load('estate:id,name,slug,status'),
        ]);
    }

    public function pause(Request $request, int $boostId): JsonResponse
    {
        $user = $request->user();
        $boost = EstateBoost::where('id', $boostId)->where('user_id', $user->id)->active()->firstOrFail();

        $this->boostService->pauseBoost($boost);

        return response()->json(['success' => true, 'boost' => $boost->fresh()]);
    }

    public function resume(Request $request, int $boostId): JsonResponse
    {
        $user = $request->user();
        $boost = EstateBoost::where('id', $boostId)
            ->where('user_id', $user->id)
            ->where('status', 'paused')
            ->firstOrFail();

        $this->boostService->resumeBoost($boost);

        return response()->json(['success' => true, 'boost' => $boost->fresh()]);
    }

    public function stop(Request $request, int $boostId): JsonResponse
    {
        $user = $request->user();
        $boost = EstateBoost::where('id', $boostId)
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'paused'])
            ->firstOrFail();

        $this->boostService->stopBoost($boost);

        return response()->json(['success' => true, 'boost' => $boost->fresh()]);
    }

    public function previewPosition(Request $request): JsonResponse
    {
        $request->validate([
            'daily_bid' => 'required|integer|min:1',
            'location_id' => 'nullable|integer',
            'exclude_boost_id' => 'nullable|integer',
        ]);

        $bid = $request->daily_bid;

        // Count active boosts with higher or equal bids (exclude own boost)
        $query = EstateBoost::active();
        if ($request->exclude_boost_id) {
            $query->where('id', '!=', $request->exclude_boost_id);
        }

        // If location specified, only compare within same location
        if ($request->location_id) {
            $query->whereHas('estate', function ($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        $higherBids = (clone $query)->where('daily_bid', '>', $bid)->count();
        $equalBids = (clone $query)->where('daily_bid', '=', $bid)->count();
        $totalBoosts = (clone $query)->count() + 1; // +1 for self

        $position = $higherBids + 1; // Best case: all equal bids are after you
        $worstPosition = $higherBids + $equalBids + 1; // Worst case: all equal bids are before you

        $perPage = 20;
        $page = (int) ceil($position / $perPage);

        // Get the top bids for context (excluding own)
        $topBids = (clone $query)
            ->select('daily_bid')
            ->orderByDesc('daily_bid')
            ->limit(5)
            ->pluck('daily_bid');

        // Suggested bids to reach top 3 positions (based on others' bids only)
        $otherBidsDesc = (clone $query)->orderByDesc('daily_bid')->pluck('daily_bid')->values();
        $suggestedPositions = [];
        for ($pos = 1; $pos <= 3; $pos++) {
            if ($pos > $otherBidsDesc->count() + 1) break;
            if ($pos <= $otherBidsDesc->count()) {
                $bidAtPosition = $otherBidsDesc[$pos - 1];
                $bidNeeded = $bidAtPosition + 1; // Need to outbid the person at this position
            } else {
                $bidNeeded = 1; // No one at this position yet
            }
            // Only suggest if it's a better position AND requires a higher bid
            if ($bidNeeded > $bid && $pos < $position) {
                $suggestedPositions[] = [
                    'position' => $pos,
                    'bid_needed' => $bidNeeded,
                ];
            }
        }

        return response()->json([
            'position' => $position,
            'worst_position' => $worstPosition,
            'page' => $page,
            'total_boosted' => $totalBoosts,
            'per_page' => $perPage,
            'top_bids' => $topBids,
            'suggested_positions' => $suggestedPositions,
        ]);
    }
}
