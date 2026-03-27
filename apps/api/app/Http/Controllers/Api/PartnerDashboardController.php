<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use App\Modules\Credits\Models\EstateBoost;
use App\Modules\Estates\Models\Estate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartnerDashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['message' => 'Nincs iroda hozzárendelve.'], 403);
        }

        // Get all estate IDs belonging to the company
        $estateIds = Estate::whereHas('user', fn ($q) => $q->where('company_id', $user->company_id))
            ->pluck('id');

        // Estate counts by status
        $estateCounts = Estate::whereIn('id', $estateIds)
            ->selectRaw("status, COUNT(*) as count")
            ->groupBy('status')
            ->pluck('count', 'status');

        // Analytics: views, phone reveals, messages, favorites (last 30 days)
        $thirtyDaysAgo = now()->subDays(30);

        $recentEvents = AnalyticsEvent::whereIn('estate_id', $estateIds)
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->selectRaw("event_type, COUNT(*) as count")
            ->groupBy('event_type')
            ->pluck('count', 'event_type');

        // All-time totals
        $allTimeEvents = AnalyticsEvent::whereIn('estate_id', $estateIds)
            ->selectRaw("event_type, COUNT(*) as count")
            ->groupBy('event_type')
            ->pluck('count', 'event_type');

        // Views per day (last 14 days for chart)
        $dailyViews = AnalyticsEvent::whereIn('estate_id', $estateIds)
            ->where('event_type', 'property_view')
            ->where('created_at', '>=', now()->subDays(14))
            ->selectRaw("DATE(created_at) as date, COUNT(*) as count")
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        // Active boosts
        $activeBoostsCount = EstateBoost::whereIn('estate_id', $estateIds)
            ->where('status', 'active')
            ->count();

        // Top 5 most viewed estates (last 30 days)
        $topEstates = AnalyticsEvent::whereIn('analytics_events.estate_id', $estateIds)
            ->where('analytics_events.event_type', 'property_view')
            ->where('analytics_events.created_at', '>=', $thirtyDaysAgo)
            ->join('estates', 'estates.id', '=', 'analytics_events.estate_id')
            ->selectRaw("analytics_events.estate_id, estates.name, estates.slug, COUNT(*) as views")
            ->groupBy('analytics_events.estate_id', 'estates.name', 'estates.slug')
            ->orderByDesc('views')
            ->limit(5)
            ->get();

        // Expiring boosts: active boosts ending tomorrow or with insufficient credits
        $tomorrow = now()->addDay()->endOfDay();
        $expiringBoosts = EstateBoost::whereIn('estate_id', $estateIds)
            ->where('status', 'active')
            ->where('ends_at', '<=', $tomorrow)
            ->with('estate:id,name,photos')
            ->get()
            ->map(function ($b) {
                $photos = $b->estate?->photos ?? [];
                return [
                    'id' => $b->id,
                    'estate_name' => $b->estate?->name,
                    'estate_id' => $b->estate_id,
                    'thumbnail' => !empty($photos) ? ($photos[0]['url'] ?? null) : null,
                    'daily_bid' => $b->daily_bid,
                    'ends_at' => $b->ends_at->toIso8601String(),
                ];
            });

        // Boosts that will fail tomorrow due to insufficient credits
        $totalDailyBid = EstateBoost::whereIn('estate_id', $estateIds)
            ->where('status', 'active')
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', $tomorrow))
            ->sum('daily_bid');
        $creditShortfall = $totalDailyBid - $user->credit_balance;

        // Views per estate (for pie chart) - last 30 days
        $viewsPerEstate = AnalyticsEvent::whereIn('analytics_events.estate_id', $estateIds)
            ->where('analytics_events.event_type', 'property_view')
            ->where('analytics_events.created_at', '>=', $thirtyDaysAgo)
            ->join('estates', 'estates.id', '=', 'analytics_events.estate_id')
            ->selectRaw("analytics_events.estate_id, estates.name, COUNT(*) as views")
            ->groupBy('analytics_events.estate_id', 'estates.name')
            ->orderByDesc('views')
            ->limit(10)
            ->get();

        // Usage / limits
        $memberCount = \App\Models\User::where('company_id', $user->company_id)->count();
        $myEstateCount = Estate::where('user_id', $user->id)->count();

        return response()->json([
            'estates' => [
                'total' => $estateIds->count(),
                'approved' => $estateCounts['approved'] ?? 0,
                'draft' => $estateCounts['draft'] ?? 0,
                'pending_review' => $estateCounts['pending_review'] ?? 0,
            ],
            'analytics' => [
                'views_30d' => $recentEvents['property_view'] ?? 0,
                'phone_reveals_30d' => $recentEvents['phone_reveal'] ?? 0,
                'messages_30d' => $recentEvents['message_sent'] ?? 0,
                'favorites_30d' => $recentEvents['favorite_action'] ?? 0,
                'views_total' => $allTimeEvents['property_view'] ?? 0,
                'phone_reveals_total' => $allTimeEvents['phone_reveal'] ?? 0,
            ],
            'daily_views' => $dailyViews,
            'active_boosts' => $activeBoostsCount,
            'credit_balance' => $user->credit_balance,
            'top_estates' => $topEstates,
            'views_per_estate' => $viewsPerEstate,
            'expiring_boosts' => $expiringBoosts,
            'credit_shortfall' => max(0, $creditShortfall),
            'total_daily_bid' => $totalDailyBid,
            'limits' => [
                'members' => ['used' => $memberCount, 'max' => 8],
                'my_estates' => ['used' => $myEstateCount, 'max' => 50],
            ],
        ]);
    }
}
