<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\Estates\Models\Estate;
use App\Modules\Estates\Http\Requests\EstateRequest;
use App\Modules\Estates\Http\Resources\EstateResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\MapboxGeocodingService;
use App\Services\PhotoAnalysisService;

class PartnerEstateController extends Controller
{
    private MapboxGeocodingService $geocodingService;

    public function __construct(MapboxGeocodingService $geocodingService)
    {
        $this->geocodingService = $geocodingService;
    }

    /**
     * List all estates belonging to the user's company.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['message' => 'Nincs iroda hozzárendelve.'], 403);
        }

        $query = Estate::whereHas('user', function ($q) use ($user) {
                $q->where('company_id', $user->company_id);
            })
            ->with(['category', 'subcategory', 'location', 'user:id,first_name,last_name,email,company_id,profile_picture_id', 'user.profilePicture', 'activeBoost:id,estate_id,daily_bid,starts_at,status']);

        // Status filter
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Listing type filter
        if ($request->has('listing_type')) {
            $query->where('listing_type', $request->listing_type);
        }

        // Search by name
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // My estates only
        if ($request->has('mine') && $request->mine) {
            $query->where('user_id', $user->id);
        }

        // Sorting
        $sortField = $request->get('sort', 'created_at');
        $sortDir = $request->get('dir', 'desc');
        $allowedSorts = ['created_at', 'name', 'price', 'status', 'views'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        }

        $perPage = $request->get('per_page', 20);
        $estates = $query->paginate($perPage);

        return response()->json($estates);
    }

    /**
     * Get estate counts by status for the company.
     */
    public function counts(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['message' => 'Nincs iroda hozzárendelve.'], 403);
        }

        $baseQuery = Estate::whereHas('user', function ($q) use ($user) {
            $q->where('company_id', $user->company_id);
        });

        return response()->json([
            'all' => (clone $baseQuery)->count(),
            'draft' => (clone $baseQuery)->where('status', 'draft')->count(),
            'pending_review' => (clone $baseQuery)->where('status', 'pending_review')->count(),
            'approved' => (clone $baseQuery)->where('status', 'approved')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
            'archived' => (clone $baseQuery)->where('status', 'archived')->count(),
        ]);
    }

    /**
     * Show a single estate (must belong to the company).
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $estate = Estate::with(['category', 'subcategory', 'location', 'user:id,first_name,last_name,email,company_id'])
            ->findOrFail($id);

        // Verify company ownership
        $estateUser = $estate->user;
        if (!$estateUser || $estateUser->company_id !== $user->company_id) {
            return response()->json(['message' => 'Az ingatlan nem tartozik az irodádhoz.'], 403);
        }

        return response()->json($estate);
    }

    /**
     * Create a new estate for the authenticated partner user.
     */
    public function store(EstateRequest $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['message' => 'Nincs iroda hozzárendelve.'], 403);
        }

        // Max 50 estates per user
        $estateCount = Estate::where('user_id', $user->id)->count();
        if ($estateCount >= 50) {
            return response()->json([
                'message' => 'Elérted a maximális hirdetésszámot (50).',
            ], 422);
        }

        try {
            $validated = $request->validated();
            $validated['user_id'] = $user->id;

            // Title → name compatibility
            if (isset($validated['title']) && !isset($validated['name'])) {
                $validated['name'] = $validated['title'];
            }

            // Address handling
            if (isset($validated['address']) && is_array($validated['address'])) {
                $validated['address_data'] = $validated['address'];
                $validated['zip'] = $validated['address']['zip'] ?? null;
                $validated['address'] = $validated['address']['street'] ?? null;
            }

            // Geocoding
            if (!empty($validated['address_data'])) {
                $locationName = null;
                if (!empty($validated['location_id'])) {
                    $location = \App\Modules\Locations\Models\Location::find($validated['location_id']);
                    $locationName = $location?->name;
                }
                $addressString = $this->geocodingService->buildAddressString($validated['address_data'], $locationName);
                $coordinates = $this->geocodingService->geocode($addressString);
                if ($coordinates) {
                    $validated['address_data']['coordinates'] = $coordinates;
                }
            }

            // Attributes
            if (isset($validated['attributes'])) {
                $validated['custom_attributes'] = $validated['attributes'];
                unset($validated['attributes']);
            }

            // Generate slug
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();
            }

            $validated['status'] = 'draft';

            $estate = Estate::create($validated);
            $estate->load(['category', 'subcategory', 'location', 'user']);

            // Feed event
            \App\Models\FeedItem::createEvent('estate_created', $user->company_id, $user->id, $estate->id);

            return response()->json([
                'success' => true,
                'message' => 'Ingatlan sikeresen létrehozva piszkozatként!',
                'estate' => $estate,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Partner estate creation error: ' . $e->getMessage(), [
                'user_id' => $user->id,
            ]);

            return response()->json([
                'message' => 'Hiba történt az ingatlan létrehozása során.',
            ], 500);
        }
    }

    /**
     * Update an estate (must belong to the company).
     */
    public function update(EstateRequest $request, int $estateId): JsonResponse
    {
        $user = $request->user();
        $estate = Estate::findOrFail($estateId);

        // Verify company ownership
        $estateUser = $estate->user;
        if (!$estateUser || $estateUser->company_id !== $user->company_id) {
            return response()->json(['message' => 'Az ingatlan nem tartozik az irodádhoz.'], 403);
        }

        try {
            $validated = $request->validated();
            unset($validated['status']);

            if (isset($validated['title']) && !isset($validated['name'])) {
                $validated['name'] = $validated['title'];
            }

            // Address handling
            if (isset($validated['address']) && is_array($validated['address'])) {
                $validated['address_data'] = $validated['address'];
                $validated['zip'] = $validated['address']['zip'] ?? null;
                $validated['address'] = $validated['address']['street'] ?? null;
            }

            // Geocoding if address changed
            $addressChanged = isset($validated['address_data']) || isset($validated['address']) || isset($validated['location_id']);
            if ($addressChanged) {
                $addressData = $validated['address_data'] ?? $estate->address_data ?? [];
                $locationId = $validated['location_id'] ?? $estate->location_id;
                $locationName = null;
                if ($locationId) {
                    $location = \App\Modules\Locations\Models\Location::find($locationId);
                    $locationName = $location?->name;
                }
                $addressString = $this->geocodingService->buildAddressString($addressData, $locationName);
                $coordinates = $this->geocodingService->geocode($addressString);
                if ($coordinates) {
                    $addressData['coordinates'] = $coordinates;
                    $validated['address_data'] = $addressData;
                }
            }

            // Attributes
            if (isset($validated['attributes'])) {
                $validated['custom_attributes'] = $validated['attributes'];
                unset($validated['attributes']);
            }

            // Re-review if approved
            if ($estate->status === 'approved') {
                $validated['admin_review_status'] = 'pending';
            }

            // Fill first to detect changes, then save
            $estate->fill($validated);
            $changedFields = array_keys($estate->getDirty());
            $estate->save();
            $estate->load(['category', 'subcategory', 'location', 'user']);

            // Feed event
            if (!empty($changedFields)) {
                \App\Models\FeedItem::createEvent('estate_updated', $user->company_id, $user->id, $estate->id, [
                    'changed' => $changedFields,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Ingatlan sikeresen frissítve!',
                'estate' => $estate,
            ]);
        } catch (\Exception $e) {
            Log::error('Partner estate update error: ' . $e->getMessage(), [
                'estate_id' => $estateId,
                'user_id' => $user->id,
            ]);

            return response()->json([
                'message' => 'Hiba történt az ingatlan frissítése során.',
            ], 500);
        }
    }

    /**
     * Delete an estate (must belong to the company).
     */
    public function destroy(Request $request, int $estateId): JsonResponse
    {
        $user = $request->user();
        $estate = Estate::findOrFail($estateId);

        $estateUser = $estate->user;
        if (!$estateUser || $estateUser->company_id !== $user->company_id) {
            return response()->json(['message' => 'Az ingatlan nem tartozik az irodádhoz.'], 403);
        }

        $estateName = $estate->name;
        $estate->delete();

        // Feed event
        \App\Models\FeedItem::createEvent('estate_deleted', $user->company_id, $user->id, null, [
            'estate_name' => $estateName,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ingatlan törölve.',
        ]);
    }

    /**
     * Submit estate for review.
     */
    public function submitForReview(Request $request, int $estateId): JsonResponse
    {
        $user = $request->user();
        $estate = Estate::findOrFail($estateId);

        $estateUser = $estate->user;
        if (!$estateUser || $estateUser->company_id !== $user->company_id) {
            return response()->json(['message' => 'Az ingatlan nem tartozik az irodádhoz.'], 403);
        }

        if (!in_array($estate->status, ['draft', 'rejected'])) {
            return response()->json(['message' => 'Csak piszkozat vagy elutasított ingatlan nyújtható be.'], 422);
        }

        $estate->submitForReview();

        // Feed event
        \App\Models\FeedItem::createEvent('estate_submitted', $user->company_id, $user->id, $estate->id);

        return response()->json([
            'success' => true,
            'message' => 'Ingatlan beküldve és közzétéve!',
            'estate' => $estate->fresh(['category', 'subcategory', 'location', 'user']),
        ]);
    }

    /**
     * Upload photos to an estate.
     */
    public function uploadPhotos(Request $request, int $estateId): JsonResponse
    {
        $user = $request->user();
        $estate = Estate::findOrFail($estateId);

        $estateUser = $estate->user;
        if (!$estateUser || $estateUser->company_id !== $user->company_id) {
            return response()->json(['message' => 'Az ingatlan nem tartozik az irodádhoz.'], 403);
        }

        $currentPhotos = $estate->photos ?? [];

        // Max 8 photos per estate
        $request->validate([
            'photos' => 'required|array|max:' . max(1, 8 - count($currentPhotos)),
            'photos.*' => 'image|max:102400',
        ]);

        if (count($currentPhotos) >= 8) {
            return response()->json([
                'message' => 'Az ingatlanhoz maximum 8 kép tölthető fel.',
            ], 422);
        }

        $uploadedPhotos = [];
        $nextOrder = count($currentPhotos);

        foreach ($request->file('photos') as $photo) {
            $path = $photo->store('estates/' . $estate->id, 'public');
            $uploadedPhotos[] = [
                'id' => uniqid(),
                'url' => '/storage/' . $path,
                'name' => $photo->getClientOriginalName(),
                'order' => $nextOrder++,
            ];
        }

        $estate->update([
            'photos' => array_merge($currentPhotos, $uploadedPhotos),
        ]);

        // Feed event
        \App\Models\FeedItem::createEvent('estate_photos_added', $user->company_id, $user->id, $estate->id, [
            'count' => count($uploadedPhotos),
        ]);

        return response()->json([
            'success' => true,
            'message' => count($uploadedPhotos) . ' kép feltöltve.',
            'photos' => $estate->fresh()->photos,
        ]);
    }

    /**
     * Delete a photo from an estate.
     */
    public function deletePhoto(Request $request, int $estateId, string $photoId): JsonResponse
    {
        $user = $request->user();
        $estate = Estate::findOrFail($estateId);

        $estateUser = $estate->user;
        if (!$estateUser || $estateUser->company_id !== $user->company_id) {
            return response()->json(['message' => 'Az ingatlan nem tartozik az irodádhoz.'], 403);
        }

        $photos = $estate->photos ?? [];
        $photos = array_values(array_filter($photos, fn($p) => ($p['id'] ?? '') !== $photoId));

        // Re-order
        foreach ($photos as $i => &$p) {
            $p['order'] = $i;
        }

        $estate->update(['photos' => $photos]);

        return response()->json([
            'success' => true,
            'photos' => $photos,
        ]);
    }

    /**
     * Reorder photos.
     */
    public function reorderPhotos(Request $request, int $estateId): JsonResponse
    {
        $user = $request->user();
        $estate = Estate::findOrFail($estateId);

        $estateUser = $estate->user;
        if (!$estateUser || $estateUser->company_id !== $user->company_id) {
            return response()->json(['message' => 'Az ingatlan nem tartozik az irodádhoz.'], 403);
        }

        $request->validate([
            'photo_ids' => 'required|array',
        ]);

        $currentPhotos = $estate->photos ?? [];
        $photoMap = [];
        foreach ($currentPhotos as $photo) {
            $photoMap[$photo['id']] = $photo;
        }

        $reordered = [];
        foreach ($request->photo_ids as $i => $id) {
            if (isset($photoMap[$id])) {
                $photoMap[$id]['order'] = $i;
                $reordered[] = $photoMap[$id];
            }
        }

        $estate->update(['photos' => $reordered]);

        return response()->json([
            'success' => true,
            'photos' => $reordered,
        ]);
    }

    /**
     * Get price statistics for a given location + category combination.
     */
    public function priceStats(Request $request): JsonResponse
    {
        $request->validate([
            'location_id' => 'required|integer|exists:locations,id',
            'category_id' => 'required|integer|exists:categories,id',
            'listing_type' => 'required|in:sale,rent',
            'subcategory_id' => 'nullable|integer|exists:subcategories,id',
            'currency' => 'nullable|string|in:HUF,EUR',
        ]);

        $currency = $request->input('currency', 'HUF');

        // Get the location's county_id for county-level fallback
        $location = DB::table('locations')->where('id', $request->location_id)->first();
        $countyId = $location?->county_id;

        // Try 3 levels: exact location, county-wide, national
        $levels = [
            'location' => fn ($q) => $q->where('location_id', $request->location_id),
            'county' => fn ($q) => $q->whereIn('location_id', DB::table('locations')->where('county_id', $countyId)->pluck('id')),
            'national' => fn ($q) => $q,
        ];

        $result = null;
        $level = null;

        foreach ($levels as $levelName => $scope) {
            $query = Estate::where('status', 'approved')
                ->where('listing_type', $request->listing_type)
                ->where('category_id', $request->category_id)
                ->where('currency', $currency)
                ->where('price', '>', 0);

            if ($request->subcategory_id) {
                $query->where('subcategory_id', $request->subcategory_id);
            }

            $scope($query);

            $count = $query->count();

            if ($count >= 3) {
                $prices = $query->pluck('price')->sort()->values();
                $count = $prices->count();

                // Remove outliers (below 5th and above 95th percentile)
                $p5 = (int) floor($count * 0.05);
                $p95 = (int) ceil($count * 0.95) - 1;
                $filtered = $prices->slice($p5, $p95 - $p5 + 1)->values();

                $result = [
                    'min' => (float) $filtered->min(),
                    'max' => (float) $filtered->max(),
                    'avg' => round((float) $filtered->avg()),
                    'median' => (float) $filtered->median(),
                    'count' => $count,
                    'p25' => (float) $prices->get((int) floor($count * 0.25)),
                    'p75' => (float) $prices->get((int) floor($count * 0.75)),
                ];
                $level = $levelName;
                break;
            }
        }

        if (!$result) {
            return response()->json([
                'available' => false,
                'message' => 'Nincs elegendő adat az árelemzéshez.',
            ]);
        }

        return response()->json([
            'available' => true,
            'level' => $level,
            'currency' => $currency,
            'stats' => $result,
        ]);
    }

    /**
     * Analyze estate photos with AI for quality feedback.
     */
    /**
     * Analyze a single estate photo with AI.
     */
    public function analyzePhoto(Request $request, int $estateId, string $photoId, PhotoAnalysisService $photoAnalysisService): JsonResponse
    {
        $user = $request->user();
        $estate = Estate::findOrFail($estateId);

        $estateUser = $estate->user;
        if (!$estateUser || $estateUser->company_id !== $user->company_id) {
            return response()->json(['message' => 'Az ingatlan nem tartozik az irodádhoz.'], 403);
        }

        $photos = $estate->photos ?? [];
        $photoIndex = null;
        $photo = null;

        foreach ($photos as $i => $p) {
            if ((string) ($p['id'] ?? '') === $photoId) {
                $photoIndex = $i;
                $photo = $p;
                break;
            }
        }

        if ($photo === null) {
            return response()->json(['message' => 'A kép nem található.'], 404);
        }

        // Skip if already analyzed
        if (!empty($photo['analysis'])) {
            return response()->json([
                'success' => true,
                'analysis' => $photo['analysis'],
                'cached' => true,
            ]);
        }

        $results = $photoAnalysisService->analyzePhotos([$photo]);

        if (empty($results) || empty($results[$photoId]) || !empty($results[$photoId]['error'])) {
            $msg = $results[$photoId]['suggestion'] ?? 'Az AI képelemzés nem sikerült.';
            return response()->json([
                'success' => false,
                'message' => $msg,
            ], 503);
        }

        $analysis = $results[$photoId];

        // Save analysis into the photo
        $photos[$photoIndex]['analysis'] = $analysis;
        $estate->update(['photos' => $photos]);

        // Update flagged photos
        $flaggedIds = [];
        foreach ($photos as $p) {
            if (($p['analysis']['score'] ?? 99) <= 2) {
                $flaggedIds[] = $p['id'];
            }
        }
        $estate->update(['flagged_photos' => !empty($flaggedIds) ? $flaggedIds : null]);

        return response()->json([
            'success' => true,
            'analysis' => $analysis,
        ]);
    }
}
