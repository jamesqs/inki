<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\Estates\Models\Estate;
use App\Modules\Companies\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    /**
     * Get AI usage statistics for estates
     * GET /api/admin/statistics/ai-usage
     */
    public function aiUsage(): \Illuminate\Http\JsonResponse
    {
        $totalEstates = Estate::count();
        $aiDescriptionCount = Estate::withAiDescription()->count();
        $aiTitleCount = Estate::withAiTitle()->count();
        $bothAiCount = Estate::withAiDescription()
            ->withAiTitle()
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_estates' => $totalEstates,
                'ai_generated_descriptions' => $aiDescriptionCount,
                'ai_generated_titles' => $aiTitleCount,
                'both_ai_generated' => $bothAiCount,
                'ai_description_percentage' => $totalEstates > 0
                    ? round(($aiDescriptionCount / $totalEstates) * 100, 2)
                    : 0,
                'ai_title_percentage' => $totalEstates > 0
                    ? round(($aiTitleCount / $totalEstates) * 100, 2)
                    : 0,
            ]
        ]);
    }

    /**
     * Get dashboard statistics
     * GET /api/private/v1/admin/statistics/dashboard
     */
    public function dashboard(Request $request): \Illuminate\Http\JsonResponse
    {
        $filter = $request->query('filter', 'this_month');

        // Get date range based on filter
        [$startDate, $endDate] = $this->getDateRange($filter);

        // Basic stats (all time)
        $totalProperties = Estate::count();
        $totalCompanies = Company::count();
        $totalUsers = User::count();

        // Properties by status (all time) - consistent with EstateController::counts()
        // "All" excludes pending admin review estates
        $allCount = Estate::where(function($q) {
            $q->where('status', '!=', 'approved')
              ->orWhere(function($subQ) {
                  $subQ->where('status', 'approved')
                       ->where(function($adminQ) {
                           $adminQ->where('admin_review_status', '!=', 'pending')
                                  ->orWhereNull('admin_review_status');
                       });
              });
        })->count();

        $propertiesByStatus = [
            'all' => $allCount,
            'pending_admin_review' => Estate::where('status', 'approved')
                ->where('admin_review_status', 'pending')
                ->count(),
            'approved' => Estate::where('status', 'approved')
                ->where(function($q) {
                    $q->whereIn('admin_review_status', ['approved', 'suggestions_sent'])
                      ->orWhereNull('admin_review_status');
                })
                ->count(),
            'draft' => Estate::where('status', 'draft')->count(),
            'pending_review' => Estate::where('status', 'pending_review')->count(),
            'rejected' => Estate::where('status', 'rejected')->count(),
            'returned_to_draft' => Estate::where('status', 'draft')
                ->where('admin_review_status', 'returned_to_draft')
                ->count(),
            'archived' => Estate::onlyTrashed()->count(),
        ];

        // New listings in the selected period
        $newListingsThisMonth = Estate::whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // New companies in the selected period
        $newCompaniesThisMonth = Company::whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // New users in the selected period
        $newUsersThisMonth = User::whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Properties per month (last 6 months)
        $propertiesPerMonth = [];
        $companiesPerMonth = [];
        $usersPerMonth = [];
        $months = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('F');

            $propertiesPerMonth[] = Estate::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();

            $companiesPerMonth[] = Company::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();

            $usersPerMonth[] = User::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }

        // Properties by category
        $categoriesData = Estate::join('categories', 'estates.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('count(*) as count'))
            ->groupBy('categories.id', 'categories.name')
            ->get();

        $categories = $categoriesData->pluck('name')->toArray();
        $categoryValues = $categoriesData->pluck('count')->toArray();

        // If no categories, provide empty arrays
        if (empty($categories)) {
            $categories = [];
            $categoryValues = [];
        }

        // Recent activity (within selected period)
        $recentEstates = Estate::with(['user', 'category'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($estate) {
                return [
                    'type' => 'property_listed',
                    'title' => 'Új ingatlan hirdetve',
                    'description' => $estate->name ?? 'Névtelen ingatlan',
                    'time' => $estate->created_at->diffForHumans(),
                    'created_at' => $estate->created_at,
                ];
            });

        $recentCompanies = Company::whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($company) {
                return [
                    'type' => 'company_registered',
                    'title' => 'Új cég regisztrált',
                    'description' => $company->name ?? 'Névtelen cég',
                    'time' => $company->created_at->diffForHumans(),
                    'created_at' => $company->created_at,
                ];
            });

        $recentActivity = collect([$recentEstates, $recentCompanies])
            ->flatten(1)
            ->sortByDesc('created_at')
            ->take(4)
            ->values()
            ->toArray();

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'properties' => $totalProperties,
                    'newListings' => $newListingsThisMonth,
                    'companies' => $totalCompanies,
                    'newCompanies' => $newCompaniesThisMonth,
                    'users' => $totalUsers,
                    'newUsers' => $newUsersThisMonth,
                ],
                'propertiesByStatus' => $propertiesByStatus,
                'chartData' => [
                    'months' => $months,
                    'propertiesPerMonth' => $propertiesPerMonth,
                    'companiesPerMonth' => $companiesPerMonth,
                    'usersPerMonth' => $usersPerMonth,
                    'categories' => $categories,
                    'categoryValues' => $categoryValues,
                ],
                'recentActivity' => $recentActivity,
            ]
        ]);
    }

    /**
     * Get date range based on filter
     */
    private function getDateRange(string $filter): array
    {
        $now = Carbon::now();

        switch ($filter) {
            case 'today':
                return [$now->copy()->startOfDay(), $now->copy()->endOfDay()];

            case 'yesterday':
                return [
                    $now->copy()->subDay()->startOfDay(),
                    $now->copy()->subDay()->endOfDay()
                ];

            case 'this_week':
                return [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()];

            case 'last_week':
                return [
                    $now->copy()->subWeek()->startOfWeek(),
                    $now->copy()->subWeek()->endOfWeek()
                ];

            case 'this_month':
                return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()];

            case 'last_30_days':
                return [$now->copy()->subDays(30)->startOfDay(), $now->copy()->endOfDay()];

            default:
                return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()];
        }
    }
}
