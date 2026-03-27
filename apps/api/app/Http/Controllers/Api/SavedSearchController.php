<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SavedSearch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SavedSearchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $searches = SavedSearch::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $searches,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:filter,ai',
            'name' => 'required|string|max:255',
            'filters' => 'nullable|array',
            'ai_query' => 'nullable|string|max:1000',
            'ai_message' => 'nullable|string|max:2000',
            'properties_snapshot' => 'nullable|array',
        ]);

        $user = $request->user();

        // Limit: max 50 saved searches per user
        $count = SavedSearch::where('user_id', $user->id)->count();
        if ($count >= 50) {
            return response()->json([
                'success' => false,
                'message' => 'Elérted a mentett keresések maximális számát (50).',
            ], 422);
        }

        $search = SavedSearch::create([
            ...$validated,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Keresés elmentve.',
            'data' => $search,
        ], 201);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $search = SavedSearch::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $search->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mentett keresés törölve.',
        ]);
    }

    public function toggleNotifications(Request $request, int $id): JsonResponse
    {
        $search = SavedSearch::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $search->update([
            'notifications_enabled' => !$search->notifications_enabled,
        ]);

        return response()->json([
            'success' => true,
            'notifications_enabled' => $search->notifications_enabled,
        ]);
    }
}
