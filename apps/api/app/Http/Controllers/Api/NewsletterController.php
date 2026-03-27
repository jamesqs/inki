<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Models\User;
use App\Models\UserNewsletterPreference;
use App\Services\NewsletterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NewsletterController extends Controller
{
    public function __construct(
        protected NewsletterService $newsletterService
    ) {
    }

    /**
     * Get all newsletters
     */
    public function index(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = Newsletter::with('creator')
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Paginate results
        $perPage = $request->get('per_page', 15);
        $newsletters = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $newsletters,
        ]);
    }

    /**
     * Get single newsletter
     */
    public function show($id): \Illuminate\Http\JsonResponse
    {
        $newsletter = Newsletter::with('creator')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $newsletter,
        ]);
    }

    /**
     * Create new newsletter
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:weekly,monthly,featured,new_listings,price_alert,manual',
            'status' => 'sometimes|in:draft,scheduled',
            'scheduled_at' => 'nullable|date|after:now',
            'recipient_filters' => 'nullable|array',
        ]);

        $newsletter = Newsletter::create([
            ...$validated,
            'created_by' => Auth::id(),
            'status' => $validated['status'] ?? 'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hírlevél sikeresen létrehozva!',
            'data' => $newsletter,
        ], 201);
    }

    /**
     * Update newsletter
     */
    public function update(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $newsletter = Newsletter::findOrFail($id);

        if (!$newsletter->canBeEdited()) {
            return response()->json([
                'success' => false,
                'message' => 'Ez a hírlevél már nem szerkeszthető (status: ' . $newsletter->status . ')',
            ], 422);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'subject' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'type' => 'sometimes|in:weekly,monthly,featured,new_listings,price_alert,manual',
            'status' => 'sometimes|in:draft,scheduled',
            'scheduled_at' => 'nullable|date|after:now',
            'recipient_filters' => 'nullable|array',
        ]);

        $newsletter->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Hírlevél sikeresen frissítve!',
            'data' => $newsletter,
        ]);
    }

    /**
     * Delete newsletter
     */
    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $newsletter = Newsletter::findOrFail($id);

        if (!$newsletter->canBeEdited()) {
            return response()->json([
                'success' => false,
                'message' => 'Ez a hírlevél már nem törölhető (status: ' . $newsletter->status . ')',
            ], 422);
        }

        $newsletter->delete();

        return response()->json([
            'success' => true,
            'message' => 'Hírlevél sikeresen törölve!',
        ]);
    }

    /**
     * Send newsletter immediately (async by default)
     */
    public function send(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $newsletter = Newsletter::findOrFail($id);

        if (!$newsletter->canBeSent()) {
            return response()->json([
                'success' => false,
                'message' => 'Ez a hírlevél nem küldhető (status: ' . $newsletter->status . ')',
            ], 422);
        }

        try {
            // Use async by default, but allow sync for small lists or testing
            $async = $request->get('async', true);
            $result = $this->newsletterService->sendNewsletter($newsletter, $async);

            if (isset($result['queued']) && $result['queued']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'data' => [
                        'queued' => true,
                        'estimated_recipients' => $result['estimated_recipients'],
                    ],
                ], 202); // Accepted - processing in background
            }

            return response()->json([
                'success' => true,
                'message' => sprintf(
                    'Hírlevél küldése sikeres! Elküldve: %d, Sikertelen: %d',
                    $result['sent'],
                    $result['failed']
                ),
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Hiba történt a hírlevél küldése során: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send test newsletter
     */
    public function sendTest(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $newsletter = Newsletter::findOrFail($id);

        try {
            $this->newsletterService->sendTest($newsletter, $validated['email']);

            return response()->json([
                'success' => true,
                'message' => 'Teszt hírlevél elküldve: ' . $validated['email'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Hiba történt a teszt hírlevél küldése során: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get newsletter statistics
     */
    public function statistics($id): \Illuminate\Http\JsonResponse
    {
        $newsletter = Newsletter::findOrFail($id);
        $stats = $this->newsletterService->getStatistics($newsletter);

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Get recipient preview
     */
    public function recipients($id): \Illuminate\Http\JsonResponse
    {
        $newsletter = Newsletter::findOrFail($id);
        $recipients = $this->newsletterService->getRecipients($newsletter);

        return response()->json([
            'success' => true,
            'data' => [
                'count' => $recipients->count(),
                'recipients' => $recipients->take(100)->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ];
                }),
            ],
        ]);
    }

    /**
     * Get subscriber statistics
     */
    public function subscriberStats(): \Illuminate\Http\JsonResponse
    {
        $totalUsers = User::count();
        $usersWithPreferences = UserNewsletterPreference::count();

        // Count subscribers per type
        $stats = [
            'total_users' => $totalUsers,
            'users_with_preferences' => $usersWithPreferences,
            'subscribers_by_type' => [
                'weekly_digest' => UserNewsletterPreference::where('weekly_digest', true)->count(),
                'featured_properties' => UserNewsletterPreference::where('featured_properties', true)->count(),
                'price_alerts' => UserNewsletterPreference::where('price_alerts', true)->count(),
                'new_listings' => UserNewsletterPreference::where('new_listings', true)->count(),
                'marketing_emails' => UserNewsletterPreference::where('marketing_emails', true)->count(),
            ],
            'subscribed_to_any' => UserNewsletterPreference::where(function ($q) {
                $q->where('weekly_digest', true)
                    ->orWhere('featured_properties', true)
                    ->orWhere('price_alerts', true)
                    ->orWhere('new_listings', true)
                    ->orWhere('marketing_emails', true);
            })->count(),
            'subscribed_to_none' => UserNewsletterPreference::where('weekly_digest', false)
                ->where('featured_properties', false)
                ->where('price_alerts', false)
                ->where('new_listings', false)
                ->where('marketing_emails', false)
                ->count(),
        ];

        // Recent signups (last 30 days)
        $stats['recent_signups'] = UserNewsletterPreference::where('created_at', '>=', now()->subDays(30))->count();

        // Trend: signups per day for last 14 days
        $stats['signup_trend'] = UserNewsletterPreference::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', now()->subDays(14))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Get paginated list of subscribers
     */
    public function subscribers(Request $request): \Illuminate\Http\JsonResponse
    {
        $perPage = $request->get('per_page', 25);
        $type = $request->get('type'); // Filter by subscription type
        $search = $request->get('search');

        $query = UserNewsletterPreference::with('user')
            ->join('users', 'user_newsletter_preferences.user_id', '=', 'users.id')
            ->select('user_newsletter_preferences.*', 'users.name', 'users.email');

        // Filter by type
        if ($type && in_array($type, ['weekly_digest', 'featured_properties', 'price_alerts', 'new_listings', 'marketing_emails'])) {
            $query->where($type, true);
        }

        // Search by name or email
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        $query->orderBy('user_newsletter_preferences.created_at', 'desc');

        $subscribers = $query->paginate($perPage);

        // Transform the data
        $subscribers->getCollection()->transform(function ($pref) {
            return [
                'id' => $pref->id,
                'user_id' => $pref->user_id,
                'name' => $pref->name,
                'email' => $pref->email,
                'subscriptions' => [
                    'weekly_digest' => $pref->weekly_digest,
                    'featured_properties' => $pref->featured_properties,
                    'price_alerts' => $pref->price_alerts,
                    'new_listings' => $pref->new_listings,
                    'marketing_emails' => $pref->marketing_emails,
                ],
                'preferences' => [
                    'preferred_categories' => $pref->preferred_categories,
                    'preferred_locations' => $pref->preferred_locations,
                    'min_price' => $pref->min_price,
                    'max_price' => $pref->max_price,
                ],
                'created_at' => $pref->created_at,
                'updated_at' => $pref->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $subscribers,
        ]);
    }

    /**
     * Export subscribers as CSV
     */
    public function exportSubscribers(Request $request)
    {
        $type = $request->get('type');

        $query = UserNewsletterPreference::with('user')
            ->join('users', 'user_newsletter_preferences.user_id', '=', 'users.id')
            ->select('user_newsletter_preferences.*', 'users.name', 'users.email');

        if ($type && in_array($type, ['weekly_digest', 'featured_properties', 'price_alerts', 'new_listings', 'marketing_emails'])) {
            $query->where($type, true);
        }

        $subscribers = $query->get();

        $csv = "Név,Email,Heti összefoglaló,Kiemelt ingatlanok,Ár értesítések,Új hirdetések,Marketing\n";

        foreach ($subscribers as $sub) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s\n",
                str_replace(',', ' ', $sub->name),
                $sub->email,
                $sub->weekly_digest ? 'Igen' : 'Nem',
                $sub->featured_properties ? 'Igen' : 'Nem',
                $sub->price_alerts ? 'Igen' : 'Nem',
                $sub->new_listings ? 'Igen' : 'Nem',
                $sub->marketing_emails ? 'Igen' : 'Nem'
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="subscribers-' . date('Y-m-d') . '.csv"',
        ]);
    }
}
