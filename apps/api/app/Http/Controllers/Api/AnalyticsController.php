<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class AnalyticsController extends Controller
{
    /**
     * Track an analytics event
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function track(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'event_type' => 'required|string|max:255',
            'estate_id' => 'nullable|integer|exists:estates,id',
            'user_id' => 'nullable|integer|exists:users,id',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Get session ID from cookie or generate new one
            $sessionId = $request->cookie('analytics_session')
                ?? \Illuminate\Support\Str::uuid()->toString();

            $estateId = $request->input('estate_id');
            $userId = $request->input('user_id');
            $eventType = $request->input('event_type');

            // Don't track if user is viewing their own property
            if ($estateId && $userId) {
                $estate = \App\Modules\Estates\Models\Estate::find($estateId);
                if ($estate && $estate->user_id === $userId) {
                    // Silently ignore - return success but don't create event
                    $cookie = cookie('analytics_session', $sessionId, 30);
                    return response()->json([
                        'success' => true,
                        'message' => 'Own property - not tracked'
                    ])->cookie($cookie);
                }
            }

            // For property_view events, check if this session already viewed this property
            if ($eventType === 'property_view' && $estateId) {
                $existingView = AnalyticsEvent::where('estate_id', $estateId)
                    ->where('session_id', $sessionId)
                    ->where('event_type', 'property_view')
                    ->first();

                if ($existingView) {
                    // Already tracked this view in this session - don't track again
                    $cookie = cookie('analytics_session', $sessionId, 30);
                    return response()->json([
                        'success' => true,
                        'message' => 'Already tracked in this session'
                    ])->cookie($cookie);
                }
            }

            // Create analytics event
            $event = AnalyticsEvent::create([
                'event_type' => $eventType,
                'estate_id' => $estateId,
                'user_id' => $userId,
                'metadata' => $request->input('metadata'),
                'session_id' => $sessionId,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Set session cookie if it doesn't exist (30 minutes expiry)
            $cookie = cookie('analytics_session', $sessionId, 30);

            return response()->json([
                'success' => true,
                'event_id' => $event->id
            ])->cookie($cookie);

        } catch (\Exception $e) {
            \Log::error('Analytics tracking failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to track event'
            ], 500);
        }
    }

    /**
     * Get analytics for a specific estate (admin/owner only)
     *
     * @param Request $request
     * @param int $estateId
     * @return JsonResponse
     */
    public function getEstateAnalytics(Request $request, int $estateId): JsonResponse
    {
        try {
            // Check authorization (user must be admin or estate owner)
            $user = $request->user();
            $estate = \App\Modules\Estates\Models\Estate::findOrFail($estateId);

            if (!$user || ($user->role !== 'admin' && $user->id !== $estate->user_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Get event counts grouped by event type
            $eventCounts = AnalyticsEvent::where('estate_id', $estateId)
                ->selectRaw('event_type, COUNT(*) as count')
                ->groupBy('event_type')
                ->get()
                ->pluck('count', 'event_type');

            // Get recent events
            $recentEvents = AnalyticsEvent::where('estate_id', $estateId)
                ->orderBy('created_at', 'desc')
                ->limit(50)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'event_counts' => $eventCounts,
                    'recent_events' => $recentEvents,
                    'total_views' => $eventCounts['property_view'] ?? 0,
                    'total_phone_reveals' => $eventCounts['phone_reveal'] ?? 0,
                    'total_messages' => $eventCounts['message_sent'] ?? 0,
                    'total_favorites' => AnalyticsEvent::where('estate_id', $estateId)
                        ->where('event_type', 'favorite_action')
                        ->whereJsonContains('metadata->action', 'add')
                        ->count(),
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to get estate analytics', [
                'estate_id' => $estateId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve analytics'
            ], 500);
        }
    }
}
