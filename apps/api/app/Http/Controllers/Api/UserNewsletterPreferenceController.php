<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NewsletterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserNewsletterPreferenceController extends Controller
{
    public function __construct(
        protected NewsletterService $newsletterService
    ) {
    }

    /**
     * Get user newsletter preferences
     */
    public function show(): \Illuminate\Http\JsonResponse
    {
        $user = Auth::user();
        $preference = $this->newsletterService->getOrCreatePreferences($user);

        return response()->json([
            'success' => true,
            'data' => $preference,
        ]);
    }

    /**
     * Update user newsletter preferences
     */
    public function update(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'weekly_digest' => 'sometimes|boolean',
            'featured_properties' => 'sometimes|boolean',
            'price_alerts' => 'sometimes|boolean',
            'new_listings' => 'sometimes|boolean',
            'marketing_emails' => 'sometimes|boolean',
            'preferred_categories' => 'nullable|array',
            'preferred_locations' => 'nullable|array',
            'min_price' => 'nullable|integer|min:0',
            'max_price' => 'nullable|integer|min:0',
            // Seller-specific notifications
            'seller_statistics' => 'sometimes|boolean',
            'seller_listing_alerts' => 'sometimes|boolean',
            'seller_price_suggestions' => 'sometimes|boolean',
            'seller_reminders' => 'sometimes|boolean',
        ]);

        $user = Auth::user();
        $preference = $this->newsletterService->updateUserPreferences($user, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Hírlevél beállítások sikeresen frissítve!',
            'data' => $preference,
        ]);
    }

    /**
     * Unsubscribe from specific newsletter type
     */
    public function unsubscribe(Request $request, string $type): \Illuminate\Http\JsonResponse
    {
        $user = Auth::user();
        $preference = $this->newsletterService->unsubscribe($user, $type);

        return response()->json([
            'success' => true,
            'message' => 'Sikeresen leiratkoztál!',
            'data' => $preference,
        ]);
    }
}
