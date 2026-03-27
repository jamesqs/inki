<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use App\Models\User;
use App\Modules\Categories\Models\Category;
use App\Modules\Companies\Models\Company;
use App\Modules\Estates\Models\Estate;
use App\Modules\Estates\Models\EstateRemovalStatistic;
use App\Modules\Locations\Models\Location;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    /**
     * Get comprehensive overview statistics
     */
    public function overview(Request $request): JsonResponse
    {
        $period = $request->get('period', '30days');
        [$startDate, $endDate] = $this->getPeriodDates($period, $request->get('date_from'), $request->get('date_to'));

        // Core metrics
        $totalEstates = Estate::count();
        $activeEstates = Estate::where('status', 'approved')->count();
        $totalUsers = User::count();
        $totalCompanies = Company::count();

        // Period comparisons
        $previousPeriod = $this->getPreviousPeriodDates($period, $startDate);

        $newEstatesCurrent = Estate::whereBetween('created_at', [$startDate, $endDate])->count();
        $newEstatesPrevious = Estate::whereBetween('created_at', $previousPeriod)->count();

        $newUsersCurrent = User::whereBetween('created_at', [$startDate, $endDate])->count();
        $newUsersPrevious = User::whereBetween('created_at', $previousPeriod)->count();

        // Views
        $totalViews = AnalyticsEvent::where('event_type', 'property_view')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        $previousViews = AnalyticsEvent::where('event_type', 'property_view')
            ->whereBetween('created_at', $previousPeriod)
            ->count();

        // Phone reveals
        $phoneReveals = AnalyticsEvent::where('event_type', 'phone_reveal')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Messages
        $messagesSent = AnalyticsEvent::where('event_type', 'message_sent')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'totals' => [
                    'estates' => $totalEstates,
                    'active_estates' => $activeEstates,
                    'users' => $totalUsers,
                    'companies' => $totalCompanies,
                ],
                'period' => [
                    'new_estates' => $newEstatesCurrent,
                    'new_estates_change' => $this->calculateChange($newEstatesCurrent, $newEstatesPrevious),
                    'new_users' => $newUsersCurrent,
                    'new_users_change' => $this->calculateChange($newUsersCurrent, $newUsersPrevious),
                    'views' => $totalViews,
                    'views_change' => $this->calculateChange($totalViews, $previousViews),
                    'phone_reveals' => $phoneReveals,
                    'messages_sent' => $messagesSent,
                ],
            ],
        ]);
    }

    /**
     * Get estate statistics breakdown
     */
    public function estates(Request $request): JsonResponse
    {
        $period = $request->get('period', '30days');
        [$startDate, $endDate] = $this->getPeriodDates($period, $request->get('date_from'), $request->get('date_to'));

        // Base query with date filter for period-specific stats
        $periodQuery = Estate::whereBetween('created_at', [$startDate, $endDate]);

        // By status (all time for overview) - consistent with dashboard/counts
        $byStatus = [
            'approved' => Estate::where('status', 'approved')
                ->where(function($q) {
                    $q->whereIn('admin_review_status', ['approved', 'suggestions_sent'])
                      ->orWhereNull('admin_review_status');
                })
                ->count(),
            'pending_admin_review' => Estate::where('status', 'approved')
                ->where('admin_review_status', 'pending')
                ->count(),
            'pending_review' => Estate::where('status', 'pending_review')->count(),
            'draft' => Estate::where('status', 'draft')->count(),
            'rejected' => Estate::where('status', 'rejected')->count(),
            'archived' => Estate::onlyTrashed()->count(),
        ];

        // By category (filtered by period)
        $byCategory = Estate::whereBetween('estates.created_at', [$startDate, $endDate])
            ->join('categories', 'estates.category_id', '=', 'categories.id')
            ->select('categories.name', 'categories.id', DB::raw('COUNT(*) as count'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('count')
            ->get();

        // By listing type (filtered by period)
        $byListingType = Estate::whereBetween('created_at', [$startDate, $endDate])
            ->select('listing_type', DB::raw('COUNT(*) as count'))
            ->groupBy('listing_type')
            ->get()
            ->pluck('count', 'listing_type');

        // Price distribution (filtered by period)
        $priceDistribution = [
            'under_20m' => Estate::whereBetween('created_at', [$startDate, $endDate])->where('price', '<', 20000000)->count(),
            '20m_50m' => Estate::whereBetween('created_at', [$startDate, $endDate])->whereBetween('price', [20000000, 50000000])->count(),
            '50m_100m' => Estate::whereBetween('created_at', [$startDate, $endDate])->whereBetween('price', [50000000, 100000000])->count(),
            '100m_200m' => Estate::whereBetween('created_at', [$startDate, $endDate])->whereBetween('price', [100000000, 200000000])->count(),
            'over_200m' => Estate::whereBetween('created_at', [$startDate, $endDate])->where('price', '>', 200000000)->count(),
        ];

        // Daily creation trend
        $dailyCreation = Estate::whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top viewed (filtered by period)
        $topViewed = AnalyticsEvent::where('event_type', 'property_view')
            ->whereBetween('analytics_events.created_at', [$startDate, $endDate])
            ->join('estates', 'analytics_events.estate_id', '=', 'estates.id')
            ->select('estates.id', 'estates.name', 'estates.slug', DB::raw('COUNT(*) as views'))
            ->groupBy('estates.id', 'estates.name', 'estates.slug')
            ->orderByDesc('views')
            ->limit(10)
            ->get();

        // Period totals
        $periodTotal = Estate::whereBetween('created_at', [$startDate, $endDate])->count();

        return response()->json([
            'success' => true,
            'data' => [
                'by_status' => $byStatus,
                'by_category' => $byCategory,
                'by_listing_type' => $byListingType,
                'price_distribution' => $priceDistribution,
                'daily_creation' => $dailyCreation,
                'top_viewed' => $topViewed,
                'period_total' => $periodTotal,
            ],
        ]);
    }

    /**
     * Get location/geographic statistics with map data
     */
    public function locations(Request $request): JsonResponse
    {
        $period = $request->get('period', '30days');
        [$startDate, $endDate] = $this->getPeriodDates($period, $request->get('date_from'), $request->get('date_to'));

        // Filters for avg price
        $listingType = $request->get('listing_type'); // sale or rent
        $categoryId = $request->get('category_id');

        // Hungary county center coordinates for map
        $countyCoordinates = [
            'Bács-Kiskun' => [19.6897, 46.5965],
            'Baranya' => [18.2323, 46.0727],
            'Békés' => [21.0877, 46.6753],
            'Borsod-Abaúj-Zemplén' => [20.7784, 48.1035],
            'Csongrád-Csanád' => [20.1414, 46.253],
            'Fejér' => [18.4085, 47.1896],
            'Győr-Moson-Sopron' => [17.2508, 47.6849],
            'Hajdú-Bihar' => [21.4852, 47.5316],
            'Heves' => [20.3776, 47.9026],
            'Jász-Nagykun-Szolnok' => [20.1967, 47.1621],
            'Komárom-Esztergom' => [18.3834, 47.5561],
            'Nógrád' => [19.5018, 48.0388],
            'Pest' => [19.3612, 47.4338],
            'Somogy' => [17.5872, 46.4136],
            'Szabolcs-Szatmár-Bereg' => [22.0933, 48.0997],
            'Tolna' => [18.5584, 46.4278],
            'Vas' => [16.6218, 47.0938],
            'Veszprém' => [17.9093, 47.1028],
            'Zala' => [16.8416, 46.8417],
        ];

        // Estates by county (megye) - filtered by period
        $byCounty = Estate::whereBetween('estates.created_at', [$startDate, $endDate])
            ->join('locations', 'estates.location_id', '=', 'locations.id')
            ->join('counties', 'locations.county_id', '=', 'counties.id')
            ->select('counties.name', 'counties.id', DB::raw('COUNT(*) as count'))
            ->groupBy('counties.id', 'counties.name')
            ->orderByDesc('count')
            ->get()
            ->map(function ($county) use ($countyCoordinates) {
                $coords = $countyCoordinates[$county->name] ?? null;
                return [
                    'id' => $county->id,
                    'name' => $county->name,
                    'count' => $county->count,
                    'lng' => $coords[0] ?? null,
                    'lat' => $coords[1] ?? null,
                ];
            });

        // Estates by city - ALL cities with coordinates from database
        $mapCities = Estate::whereBetween('estates.created_at', [$startDate, $endDate])
            ->join('locations', 'estates.location_id', '=', 'locations.id')
            ->whereNotNull('locations.lat')
            ->whereNotNull('locations.lng')
            ->select(
                'locations.name',
                'locations.id',
                'locations.lat',
                'locations.lng',
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('locations.id', 'locations.name', 'locations.lat', 'locations.lng')
            ->orderByDesc('count')
            ->get()
            ->map(fn($city) => [
                'id' => $city->id,
                'name' => $city->name,
                'count' => $city->count,
                'lat' => (float) $city->lat,
                'lng' => (float) $city->lng,
            ]);

        // For the list: aggregate Budapest districts, show top 20
        $budapestCount = 0;
        $byCity = [];
        foreach ($mapCities as $city) {
            if (str_starts_with($city['name'], 'Budapest')) {
                $budapestCount += $city['count'];
            } else {
                $byCity[] = $city;
            }
        }

        // Add aggregated Budapest as first item
        if ($budapestCount > 0) {
            array_unshift($byCity, [
                'id' => 0,
                'name' => 'Budapest (összes kerület)',
                'count' => $budapestCount,
                'lng' => 19.0402,
                'lat' => 47.4979,
            ]);
        }

        // Limit list to top 20
        $byCity = array_slice($byCity, 0, 20);

        // Average price by county - filtered by period, listing_type, and category
        $avgPriceQuery = Estate::whereBetween('estates.created_at', [$startDate, $endDate])
            ->join('locations', 'estates.location_id', '=', 'locations.id')
            ->join('counties', 'locations.county_id', '=', 'counties.id');

        if ($listingType) {
            $avgPriceQuery->where('estates.listing_type', $listingType);
        }
        if ($categoryId) {
            $avgPriceQuery->where('estates.category_id', $categoryId);
        }

        $avgPriceByCounty = $avgPriceQuery
            ->select('counties.name', DB::raw('AVG(estates.price) as avg_price'), DB::raw('COUNT(*) as count'))
            ->groupBy('counties.id', 'counties.name')
            ->having('count', '>', 2)
            ->orderByDesc('avg_price')
            ->get();

        // Get categories for filter dropdown
        $categories = Category::select('id', 'name')->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'by_county' => $byCounty,
                'by_city' => $byCity,
                'map_points' => $mapCities, // Cities with coordinates for map
                'avg_price_by_county' => $avgPriceByCounty,
                'categories' => $categories,
            ],
        ]);
    }

    /**
     * Get user analytics
     */
    public function users(Request $request): JsonResponse
    {
        $period = $request->get('period', '30days');
        [$startDate, $endDate] = $this->getPeriodDates($period, $request->get('date_from'), $request->get('date_to'));

        // User role distribution
        $byRole = User::select('role', DB::raw('COUNT(*) as count'))
            ->groupBy('role')
            ->get()
            ->pluck('count', 'role');

        // Registration trend
        $registrationTrend = User::whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Most active users (by listings)
        $topListers = User::withCount('estates')
            ->orderByDesc('estates_count')
            ->limit(10)
            ->get(['id', 'name', 'email', 'role', 'estates_count']);

        // Users with companies
        $withCompanies = User::whereNotNull('company_id')->count();

        // Registration provider stats
        $googleRegistrations = User::where('registration_provider', 'google')->count();
        $emailRegistrations = User::where('registration_provider', '!=', 'google')
            ->orWhereNull('registration_provider')
            ->count();

        // Verified vs unverified - only for email registrations (Google users are auto-verified)
        $verified = User::whereNotNull('email_verified_at')
            ->where(function ($q) {
                $q->where('registration_provider', '!=', 'google')
                  ->orWhereNull('registration_provider');
            })
            ->count();
        $unverified = User::whereNull('email_verified_at')
            ->where(function ($q) {
                $q->where('registration_provider', '!=', 'google')
                  ->orWhereNull('registration_provider');
            })
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => User::count(),
                'by_role' => $byRole,
                'registration_trend' => $registrationTrend,
                'top_listers' => $topListers,
                'with_companies' => $withCompanies,
                'verified' => $verified,
                'unverified' => $unverified,
                'google_registrations' => $googleRegistrations,
                'email_registrations' => $emailRegistrations,
            ],
        ]);
    }

    /**
     * Get engagement/analytics data
     */
    public function engagement(Request $request): JsonResponse
    {
        $period = $request->get('period', '30days');
        [$startDate, $endDate] = $this->getPeriodDates($period, $request->get('date_from'), $request->get('date_to'));

        // Events by type
        $byEventType = AnalyticsEvent::whereBetween('created_at', [$startDate, $endDate])
            ->select('event_type', DB::raw('COUNT(*) as count'))
            ->groupBy('event_type')
            ->orderByDesc('count')
            ->get();

        // Daily engagement trend
        $dailyEngagement = AnalyticsEvent::whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('COUNT(DISTINCT session_id) as unique_sessions'),
                DB::raw('SUM(CASE WHEN event_type = "property_view" THEN 1 ELSE 0 END) as views'),
                DB::raw('SUM(CASE WHEN event_type = "phone_reveal" THEN 1 ELSE 0 END) as phone_reveals')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Hourly distribution
        $hourlyDistribution = AnalyticsEvent::whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('COUNT(*) as count'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // Conversion rates
        $totalViews = AnalyticsEvent::where('event_type', 'property_view')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        $phoneReveals = AnalyticsEvent::where('event_type', 'phone_reveal')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        $messagesSent = AnalyticsEvent::where('event_type', 'message_sent')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $conversionRates = [
            'view_to_phone' => $totalViews > 0 ? round(($phoneReveals / $totalViews) * 100, 2) : 0,
            'view_to_message' => $totalViews > 0 ? round(($messagesSent / $totalViews) * 100, 2) : 0,
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'by_event_type' => $byEventType,
                'daily_engagement' => $dailyEngagement,
                'hourly_distribution' => $hourlyDistribution,
                'conversion_rates' => $conversionRates,
                'totals' => [
                    'views' => $totalViews,
                    'phone_reveals' => $phoneReveals,
                    'messages_sent' => $messagesSent,
                ],
            ],
        ]);
    }

    /**
     * Get removal/sales statistics
     */
    public function removals(Request $request): JsonResponse
    {
        $period = $request->get('period', '90days');
        [$startDate, $endDate] = $this->getPeriodDates($period, $request->get('date_from'), $request->get('date_to'));

        // By removal reason
        $byReason = EstateRemovalStatistic::whereBetween('removed_at', [$startDate, $endDate])
            ->select('removal_reason', DB::raw('COUNT(*) as count'))
            ->groupBy('removal_reason')
            ->get()
            ->pluck('count', 'removal_reason');

        // Average days listed
        $avgDaysListed = EstateRemovalStatistic::whereBetween('removed_at', [$startDate, $endDate])
            ->avg('days_listed');

        // Price changes
        $priceStats = EstateRemovalStatistic::whereBetween('removed_at', [$startDate, $endDate])
            ->whereNotNull('final_price')
            ->selectRaw('
                AVG(price_change_percentage) as avg_change,
                SUM(CASE WHEN price_change_percentage < 0 THEN 1 ELSE 0 END) as price_dropped,
                SUM(CASE WHEN price_change_percentage > 0 THEN 1 ELSE 0 END) as price_increased,
                SUM(CASE WHEN price_change_percentage = 0 OR price_change_percentage IS NULL THEN 1 ELSE 0 END) as price_same
            ')
            ->first();

        // Monthly removals trend
        $monthlyTrend = EstateRemovalStatistic::whereBetween('removed_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE_FORMAT(removed_at, "%Y-%m") as month'),
                'removal_reason',
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('month', 'removal_reason')
            ->orderBy('month')
            ->get()
            ->groupBy('month');

        // By category
        $byCategory = EstateRemovalStatistic::whereBetween('removed_at', [$startDate, $endDate])
            ->join('categories', 'estate_removal_statistics.category_id', '=', 'categories.id')
            ->select('categories.name', 'removal_reason', DB::raw('COUNT(*) as count'))
            ->groupBy('categories.id', 'categories.name', 'removal_reason')
            ->get()
            ->groupBy('name');

        return response()->json([
            'success' => true,
            'data' => [
                'by_reason' => $byReason,
                'avg_days_listed' => round($avgDaysListed ?? 0),
                'price_stats' => $priceStats,
                'monthly_trend' => $monthlyTrend,
                'by_category' => $byCategory,
            ],
        ]);
    }

    /**
     * Get time series data for charts
     */
    public function timeSeries(Request $request): JsonResponse
    {
        $period = $request->get('period', '30days');
        $metric = $request->get('metric', 'estates');
        [$startDate, $endDate] = $this->getPeriodDates($period, $request->get('date_from'), $request->get('date_to'));

        $data = match ($metric) {
            'estates' => Estate::whereBetween('created_at', [$startDate, $endDate])
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as value'))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'users' => User::whereBetween('created_at', [$startDate, $endDate])
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as value'))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'views' => AnalyticsEvent::where('event_type', 'property_view')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as value'))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'engagement' => AnalyticsEvent::whereBetween('created_at', [$startDate, $endDate])
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as value'))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            default => collect(),
        };

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Export report data
     */
    public function export(Request $request): JsonResponse
    {
        $type = $request->get('type', 'overview');
        $period = $request->get('period', '30days');

        // Collect all report data based on type
        $data = match ($type) {
            'estates' => $this->estates($request)->getData(true)['data'],
            'users' => $this->users($request)->getData(true)['data'],
            'engagement' => $this->engagement($request)->getData(true)['data'],
            'locations' => $this->locations($request)->getData(true)['data'],
            default => $this->overview($request)->getData(true)['data'],
        };

        return response()->json([
            'success' => true,
            'data' => $data,
            'exported_at' => now()->toIso8601String(),
            'period' => $period,
            'type' => $type,
        ]);
    }

    /**
     * Get daily active estates count and net change
     */
    public function dailyActive(Request $request): JsonResponse
    {
        $period = $request->get('period', '30days');
        [$startDate, $endDate] = $this->getPeriodDates($period, $request->get('date_from'), $request->get('date_to'));

        // Daily new published estates in period
        $dailyAdded = Estate::whereNotNull('published_at')
            ->whereBetween('published_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(published_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Daily removed estates in period
        $dailyRemoved = EstateRemovalStatistic::whereBetween('removed_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(removed_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Starting active count: published before period, not yet removed at period start
        $activeBeforePeriod = Estate::whereNotNull('published_at')
            ->where('published_at', '<', $startDate)
            ->where(function ($q) use ($startDate) {
                $q->whereDoesntHave('removalStatistic')
                  ->orWhereHas('removalStatistic', function ($q2) use ($startDate) {
                      $q2->where('removed_at', '>=', $startDate);
                  });
            })
            ->count();

        // Build daily arrays with gap-filling
        $dates = [];
        $activeCount = [];
        $addedArr = [];
        $removedArr = [];
        $netChange = [];

        $current = $startDate->copy();
        $runningTotal = $activeBeforePeriod;

        while ($current <= $endDate) {
            $dateStr = $current->format('Y-m-d');
            $added = $dailyAdded[$dateStr] ?? 0;
            $removed = $dailyRemoved[$dateStr] ?? 0;
            $net = $added - $removed;
            $runningTotal += $net;

            $dates[] = $dateStr;
            $activeCount[] = $runningTotal;
            $addedArr[] = $added;
            $removedArr[] = $removed;
            $netChange[] = $net;

            $current->addDay();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'dates' => $dates,
                'active_count' => $activeCount,
                'daily_added' => $addedArr,
                'daily_removed' => $removedArr,
                'net_change' => $netChange,
            ],
        ]);
    }

    // Helper methods

    private function getPeriodDates(string $period, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $now = Carbon::now();

        if ($period === 'custom' && $dateFrom && $dateTo) {
            return [
                Carbon::parse($dateFrom)->startOfDay(),
                Carbon::parse($dateTo)->endOfDay(),
            ];
        }

        return match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            '7days' => [$now->copy()->subDays(7)->startOfDay(), $now->copy()->endOfDay()],
            '30days' => [$now->copy()->subDays(30)->startOfDay(), $now->copy()->endOfDay()],
            '90days' => [$now->copy()->subDays(90)->startOfDay(), $now->copy()->endOfDay()],
            'year' => [$now->copy()->subYear()->startOfDay(), $now->copy()->endOfDay()],
            'all' => [Carbon::create(2020, 1, 1), $now->copy()->endOfDay()],
            default => [$now->copy()->subDays(30)->startOfDay(), $now->copy()->endOfDay()],
        };
    }

    private function getPreviousPeriodDates(string $period, Carbon $currentStart): array
    {
        $days = $currentStart->diffInDays(now());
        return [
            $currentStart->copy()->subDays($days + 1),
            $currentStart->copy()->subDay(),
        ];
    }

    private function calculateChange(int $current, int $previous): float
    {
        if ($previous === 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }
}
