<?php

namespace App\Modules\Estates\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Estates\Models\Estate;
use App\Modules\Estates\Models\EstateRemovalStatistic;
use App\Modules\Estates\Http\Requests\EstateRequest;
use App\Modules\Estates\Http\Requests\RemoveEstateRequest;
use App\Modules\Estates\Http\Resources\EstateResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Mail\AdminEstateSubmittedEmail;
use App\Mail\EstateRejectedEmail;
use App\Mail\EstateApprovedEmail;
use App\Mail\EstateUploadedEmail;
use App\Services\SlackNotificationService;
use App\Services\MapboxGeocodingService;

class EstateController extends Controller
{
    private MapboxGeocodingService $geocodingService;

    public function __construct(MapboxGeocodingService $geocodingService)
    {
        $this->geocodingService = $geocodingService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        // Public index only shows approved estates
        $query = Estate::query()
            ->approved();

        // Conditional eager loading based on 'fields' parameter
        // Default: load only essential fields
        // Available scopes: 'minimal', 'list', 'full'
        $scope = request('scope', 'list');
        $with = $this->getEagerLoadRelations($scope);

        if (!empty($with)) {
            $query->with($with);
        }

        // Category filtering - support both ID and slug
        if (request()->has('category_id')) {
            $query->where('category_id', request('category_id'));
        } elseif (request()->has('category_slug')) {
            // Find category by slug and filter
            $category = \App\Modules\Categories\Models\Category::where('slug', request('category_slug'))->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Subcategory filtering - support both ID and slug
        if (request()->has('subcategory_id')) {
            $query->where('subcategory_id', request('subcategory_id'));
        } elseif (request()->has('subcategory_slug')) {
            // Find subcategory by slug and filter
            $subcategory = \App\Modules\Categories\Models\Subcategory::where('slug', request('subcategory_slug'))->first();
            if ($subcategory) {
                $query->where('subcategory_id', $subcategory->id);
            }
        }

        // Location filtering - support both ID and slug with hierarchical search
        if (request()->has('location_id')) {
            $query->where('location_id', request('location_id'));
        } elseif (request()->has('location_slugs')) {
            // Handle multiple location slugs (comma-separated)
            $locationSlugs = explode(',', request('location_slugs'));
            $allLocationIds = [];

            foreach ($locationSlugs as $locationSlug) {
                $locationSlug = trim($locationSlug);

                // Check if it's a county slug (ends with '-megye')
                if (str_ends_with($locationSlug, '-megye')) {
                    $countyNameSlug = str_replace('-megye', '', $locationSlug);
                    $countyName = \App\Modules\Counties\Models\County::where('name', 'like', str_replace('-', '%', $countyNameSlug) . '%')
                        ->first();

                    if ($countyName) {
                        $locations = \App\Modules\Locations\Models\Location::where('county_id', $countyName->id)->get();
                        foreach ($locations as $location) {
                            $allLocationIds[] = $location->id;
                            if ($location->has_districts) {
                                $districtIds = \App\Modules\Locations\Models\Location::where('name', 'like', $location->name . ' %')
                                    ->pluck('id')->toArray();
                                $allLocationIds = array_merge($allLocationIds, $districtIds);
                            }
                        }
                    }
                } else {
                    // Find location by slug
                    $location = \App\Modules\Locations\Models\Location::where('slug', $locationSlug)->first();
                    if ($location) {
                        if ($location->has_districts) {
                            $districtIds = \App\Modules\Locations\Models\Location::where(function ($q) use ($location) {
                                $q->where('id', $location->id)
                                  ->orWhere('name', 'like', $location->name . ' %');
                            })->pluck('id')->toArray();
                            $allLocationIds = array_merge($allLocationIds, $districtIds);
                        } else {
                            $allLocationIds[] = $location->id;
                        }
                    }
                }
            }

            if (!empty($allLocationIds)) {
                $query->whereIn('location_id', array_unique($allLocationIds));
            }
        } elseif (request()->has('location_slug')) {
            $locationSlug = request('location_slug');

            // Check if it's a county slug (ends with '-megye')
            if (str_ends_with($locationSlug, '-megye')) {
                // Extract county name from slug (e.g., "pest-megye" -> "Pest")
                $countyNameSlug = str_replace('-megye', '', $locationSlug);
                // Convert slug to proper case (e.g., "pest" -> "Pest", "bacs-kiskun" -> "Bács-Kiskun")
                $countyName = \App\Modules\Counties\Models\County::where('name', 'like', str_replace('-', '%', $countyNameSlug) . '%')
                    ->first();

                if ($countyName) {
                    // Get all locations in this county
                    $locations = \App\Modules\Locations\Models\Location::where('county_id', $countyName->id)->get();
                    $locationIds = [];

                    foreach ($locations as $location) {
                        // Add the location itself
                        $locationIds[] = $location->id;

                        // If location has districts, add all districts too
                        if ($location->has_districts) {
                            $districtIds = \App\Modules\Locations\Models\Location::where('name', 'like', $location->name . ' %')
                                ->pluck('id')
                                ->toArray();
                            $locationIds = array_merge($locationIds, $districtIds);
                        }
                    }

                    if (!empty($locationIds)) {
                        $query->whereIn('location_id', array_unique($locationIds));
                    }
                }
            } else {
                // Find location by slug
                $location = \App\Modules\Locations\Models\Location::where('slug', $locationSlug)->first();
                if ($location) {
                    // Check if this location has districts (like Budapest)
                    // If so, include all districts (locations with names starting with this location's name)
                    if ($location->has_districts) {
                        $locationIds = \App\Modules\Locations\Models\Location::where(function ($q) use ($location) {
                            $q->where('id', $location->id)
                              ->orWhere('name', 'like', $location->name . ' %');
                        })->pluck('id')->toArray();
                        $query->whereIn('location_id', $locationIds);
                    } else {
                        // Normal location - exact match
                        $query->where('location_id', $location->id);
                    }
                }
            }
        }

        // Street filtering (search within address_data JSON)
        if (request()->has('street') && request('street') !== '') {
            $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(address_data, '$.street')) LIKE ?", ['%' . request('street') . '%']);
        }

        // Listing type filtering (sale/rent)
        if (request()->has('listing_type')) {
            $query->where('listing_type', request('listing_type'));
        }

        // Price filtering
        if (request()->has('price_min')) {
            $query->where('price', '>=', request('price_min'));
        }
        if (request()->has('price_max')) {
            $query->where('price', '<=', request('price_max'));
        }

        // New building filtering
        if (request()->has('is_new_building') && request('is_new_building') == '1') {
            $query->where('is_new_building', true);
        }

        // Area filtering (stored in custom_attributes as 'alapterulet')
        if (request()->has('area_min')) {
            $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.alapterulet') AS UNSIGNED) >= ?", [request('area_min')]);
        }
        if (request()->has('area_max')) {
            $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.alapterulet') AS UNSIGNED) <= ?", [request('area_max')]);
        }

        // Bedrooms filtering (stored as 'egesz-szobak-szama' - full rooms)
        if (request()->has('bedrooms')) {
            $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.\"egesz-szobak-szama\"') AS UNSIGNED) >= ?", [request('bedrooms')]);
        }

        // Bathrooms filtering (stored as 'furdoszobak-szama')
        if (request()->has('bathrooms')) {
            $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.\"furdoszobak-szama\"') AS UNSIGNED) >= ?", [request('bathrooms')]);
        }

        // Total rooms filtering (sum of full + half rooms)
        if (request()->has('rooms')) {
            $query->whereRaw("(CAST(JSON_EXTRACT(custom_attributes, '$.\"egesz-szobak-szama\"') AS UNSIGNED) + CAST(JSON_EXTRACT(custom_attributes, '$.\"fel-szobak-szama\"') AS UNSIGNED)) >= ?", [request('rooms')]);
        }

        // Custom attributes filtering
        // Example: attributes[alapterulet][min] = 50
        if (request()->has('attributes')) {
            foreach (request('attributes') as $attrKey => $attrValue) {
                // Sanitize attribute key — only allow alphanumeric, dash, underscore
                if (!preg_match('/^[a-zA-Z0-9_\-]+$/', $attrKey)) {
                    continue;
                }

                if (is_array($attrValue)) {
                    // Range filter (min/max)
                    if (isset($attrValue['min'])) {
                        $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.{$attrKey}') AS UNSIGNED) >= ?", [(int) $attrValue['min']]);
                    }
                    if (isset($attrValue['max'])) {
                        $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.{$attrKey}') AS UNSIGNED) <= ?", [(int) $attrValue['max']]);
                    }
                } else {
                    // Exact match
                    $query->whereRaw("JSON_EXTRACT(custom_attributes, '$.{$attrKey}') = ?", [$attrValue]);
                }
            }
        }

        // If you need to search by specific fields
        if ($name = request('name')) {
            $query->where('name', 'like', "%{$name}%");
        }

        // Sorting - support both new format (sort) and old format (sort_by + sort_order)
        if (request()->has('sort')) {
            // New format: sort=newest, sort=price_asc, etc.
            $sortMap = [
                'newest' => ['created_at', 'desc'],
                'oldest' => ['created_at', 'asc'],
                'price_asc' => ['price', 'asc'],
                'price_desc' => ['price', 'desc'],
                'area_asc' => ['alapterulet_numeric', 'asc'],
                'area_desc' => ['alapterulet_numeric', 'desc'],
            ];

            $sortValue = request('sort', 'newest');
            [$sortBy, $sortOrder] = $sortMap[$sortValue] ?? ['created_at', 'desc'];

            // For area sorting, we need to sort by the JSON field
            if (in_array($sortValue, ['area_asc', 'area_desc'])) {
                $query->orderByRaw("CAST(JSON_EXTRACT(custom_attributes, '$.alapterulet') AS UNSIGNED) {$sortOrder}");
            } else {
                $query->orderBy($sortBy, $sortOrder);
            }
        } else {
            // Old format: sort_by=price&sort_order=asc
            $sortBy = request('sort_by', 'created_at');
            $sortOrder = in_array(strtolower(request('sort_order', 'desc')), ['asc', 'desc']) ? request('sort_order', 'desc') : 'desc';
            $query->orderBy($sortBy, $sortOrder);
        }

        // if the get parameter raw is present, return all locations without pagination
        if (request()->has('raw')) {
            $Estates = $query->get();
            return EstateResource::collection($Estates);
        }

        // Pagination
        $perPage = request('per_page', 20);
        $Estates = $query->paginate($perPage);
        return EstateResource::collection($Estates);
    }

    /**
     * Get lightweight heatmap data for all matching estates (no pagination)
     * Returns only essential fields: id, price, coordinates, and area
     */
    public function heatmapData(): \Illuminate\Http\JsonResponse
    {
        $query = Estate::query()
            ->approved()
            ->whereNotNull('address_data')
            ->whereRaw("JSON_EXTRACT(address_data, '$.coordinates.lat') IS NOT NULL")
            ->whereRaw("JSON_EXTRACT(address_data, '$.coordinates.lng') IS NOT NULL");

        // Category filtering - support both ID and slug
        if (request()->has('category_id')) {
            $query->where('category_id', request('category_id'));
        } elseif (request()->has('category_slug')) {
            $category = \App\Modules\Categories\Models\Category::where('slug', request('category_slug'))->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Subcategory filtering
        if (request()->has('subcategory_id')) {
            $query->where('subcategory_id', request('subcategory_id'));
        } elseif (request()->has('subcategory_slug')) {
            $subcategory = \App\Modules\Categories\Models\Subcategory::where('slug', request('subcategory_slug'))->first();
            if ($subcategory) {
                $query->where('subcategory_id', $subcategory->id);
            }
        }

        // Location filtering - support multiple location slugs or single slug
        if (request()->has('location_slugs')) {
            $locationSlugs = explode(',', request('location_slugs'));
            $allLocationIds = [];

            foreach ($locationSlugs as $locationSlug) {
                $locationSlug = trim($locationSlug);
                if (str_ends_with($locationSlug, '-megye')) {
                    // Find county by name (e.g., "baranya-megye" -> "Baranya")
                    $countyName = ucfirst(str_replace('-megye', '', $locationSlug));
                    $county = \Illuminate\Support\Facades\DB::table('counties')->where('name', $countyName)->first();
                    if ($county) {
                        $countyLocations = \App\Modules\Locations\Models\Location::where('county_id', $county->id)->pluck('id')->toArray();
                        $allLocationIds = array_merge($allLocationIds, $countyLocations);
                    }
                } else {
                    $location = \App\Modules\Locations\Models\Location::where('slug', $locationSlug)->first();
                    if ($location) {
                        if ($location->has_districts) {
                            $districtIds = \App\Modules\Locations\Models\Location::where(function ($q) use ($location) {
                                $q->where('id', $location->id)
                                  ->orWhere('name', 'like', $location->name . ' %');
                            })->pluck('id')->toArray();
                            $allLocationIds = array_merge($allLocationIds, $districtIds);
                        } else {
                            $allLocationIds[] = $location->id;
                        }
                    }
                }
            }

            if (!empty($allLocationIds)) {
                $query->whereIn('location_id', array_unique($allLocationIds));
            }
        } elseif (request()->has('location_slug')) {
            $locationSlug = request('location_slug');

            if (str_ends_with($locationSlug, '-megye')) {
                // Find county by name (e.g., "baranya-megye" -> "Baranya")
                $countyName = ucfirst(str_replace('-megye', '', $locationSlug));
                $county = \Illuminate\Support\Facades\DB::table('counties')->where('name', $countyName)->first();
                if ($county) {
                    $countyLocations = \App\Modules\Locations\Models\Location::where('county_id', $county->id)->pluck('id')->toArray();
                    if (!empty($countyLocations)) {
                        $query->whereIn('location_id', $countyLocations);
                    }
                }
            } else {
                $location = \App\Modules\Locations\Models\Location::where('slug', $locationSlug)->first();
                if ($location) {
                    if ($location->has_districts) {
                        $locationIds = \App\Modules\Locations\Models\Location::where(function ($q) use ($location) {
                            $q->where('id', $location->id)
                              ->orWhere('name', 'like', $location->name . ' %');
                        })->pluck('id')->toArray();
                        $query->whereIn('location_id', $locationIds);
                    } else {
                        $query->where('location_id', $location->id);
                    }
                }
            }
        }

        // Listing type filtering (sale/rent)
        if (request()->has('listing_type')) {
            $query->where('listing_type', request('listing_type'));
        }

        // Price filtering
        if (request()->has('price_min')) {
            $query->where('price', '>=', request('price_min'));
        }
        if (request()->has('price_max')) {
            $query->where('price', '<=', request('price_max'));
        }

        // New building filtering
        if (request()->has('is_new_building') && request('is_new_building') == '1') {
            $query->where('is_new_building', true);
        }

        // Area filtering
        if (request()->has('area_min')) {
            $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.alapterulet') AS UNSIGNED) >= ?", [request('area_min')]);
        }
        if (request()->has('area_max')) {
            $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.alapterulet') AS UNSIGNED) <= ?", [request('area_max')]);
        }

        // Bedrooms filtering
        if (request()->has('bedrooms')) {
            $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.\"egesz-szobak-szama\"') AS UNSIGNED) >= ?", [request('bedrooms')]);
        }

        // Bathrooms filtering
        if (request()->has('bathrooms')) {
            $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.\"furdoszobak-szama\"') AS UNSIGNED) >= ?", [request('bathrooms')]);
        }

        // Total rooms filtering
        if (request()->has('rooms')) {
            $query->whereRaw("(CAST(JSON_EXTRACT(custom_attributes, '$.\"egesz-szobak-szama\"') AS UNSIGNED) + CAST(JSON_EXTRACT(custom_attributes, '$.\"fel-szobak-szama\"') AS UNSIGNED)) >= ?", [request('rooms')]);
        }

        // Custom attributes filtering
        if (request()->has('attributes')) {
            foreach (request('attributes') as $attrKey => $attrValue) {
                // Sanitize attribute key — only allow alphanumeric, dash, underscore
                if (!preg_match('/^[a-zA-Z0-9_\-]+$/', $attrKey)) {
                    continue;
                }

                if (is_array($attrValue)) {
                    if (isset($attrValue['min'])) {
                        $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.{$attrKey}') AS UNSIGNED) >= ?", [(int) $attrValue['min']]);
                    }
                    if (isset($attrValue['max'])) {
                        $query->whereRaw("CAST(JSON_EXTRACT(custom_attributes, '$.{$attrKey}') AS UNSIGNED) <= ?", [(int) $attrValue['max']]);
                    }
                } else {
                    $query->whereRaw("JSON_EXTRACT(custom_attributes, '$.{$attrKey}') = ?", [$attrValue]);
                }
            }
        }

        // Limit to 2000 properties max for performance
        $estates = $query->limit(2000)->get(['id', 'price', 'address_data', 'custom_attributes', 'photos', 'slug']);

        // Transform to lightweight heatmap format
        $heatmapData = $estates->map(function ($estate) {
            $addressData = $estate->address_data ?? [];
            $lat = $addressData['coordinates']['lat'] ?? null;
            $lng = $addressData['coordinates']['lng'] ?? null;
            $area = $estate->custom_attributes['alapterulet'] ?? null;

            if ($lat === null || $lng === null || !$estate->price || !$area) {
                return null;
            }

            // Add small random offset for privacy (±200m)
            $offsetLat = (mt_rand(-200, 200) / 100000);
            $offsetLng = (mt_rand(-200, 200) / 100000);

            // Get first photo URL
            $photos = $estate->photos ?? [];
            $firstPhoto = null;
            if (!empty($photos) && isset($photos[0])) {
                $photo = $photos[0];
                $firstPhoto = is_array($photo) ? ($photo['url'] ?? $photo['path'] ?? null) : $photo;
            }

            return [
                'id' => $estate->id,
                'slug' => $estate->slug,
                'price' => (int) $estate->price,
                'coordinates' => [
                    (float) $lng + $offsetLng,
                    (float) $lat + $offsetLat,
                ],
                'area' => (float) $area,
                'display_mode' => $addressData['display_mode'] ?? 'street',
                'photo' => $firstPhoto,
            ];
        })->filter()->values();

        return response()->json([
            'success' => true,
            'data' => $heatmapData,
            'total' => $heatmapData->count(),
        ]);
    }

    /**
     * Search streets from approved estates' address_data
     * Returns unique street + location combinations for autocomplete
     */
    public function streetSearch(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = $request->get('q', '');
        $limit = min((int) $request->get('limit', 10), 30);

        if (strlen($query) < 2) {
            return response()->json(['data' => []]);
        }

        $results = Estate::query()
            ->approved()
            ->whereNotNull('address_data')
            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(address_data, '$.street')) LIKE ?", ['%' . $query . '%'])
            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(address_data, '$.display_mode')) IN ('exact', 'street', 'street_only')")
            ->select('address_data', 'location_id')
            ->with('location:id,name,slug')
            ->limit(100)
            ->get();

        // Group by street + location to get unique combinations
        $grouped = $results->groupBy(function ($estate) {
            $street = $estate->address_data['street'] ?? '';
            $locationId = $estate->location_id;
            return $street . '|' . $locationId;
        });

        $streetResults = $grouped->map(function ($estates, $key) {
            $first = $estates->first();
            $street = $first->address_data['street'] ?? '';
            $location = $first->location;
            $locationName = $location ? $location->name : '';
            $locationSlug = $location ? $location->slug : '';

            return [
                'street' => $street,
                'location_name' => $locationName,
                'location_slug' => $locationSlug,
                'label' => $street . ', ' . $locationName,
                'count' => $estates->count(),
            ];
        })
        ->values()
        ->sortByDesc('count')
        ->take($limit)
        ->values();

        return response()->json(['data' => $streetResults]);
    }

    /**
     * Get authenticated user's estates
     */
    public function myEstates(): \Illuminate\Http\JsonResponse
    {
        $user = request()->user();

        $estates = Estate::where('user_id', $user->id)
            ->with(['category', 'subcategory', 'location', 'user', 'highlightTypes'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'estates' => $estates,
            'total' => $estates->count()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EstateRequest $request): \Illuminate\Http\JsonResponse
    {
        try {
            $validated = $request->validated();

            // Add authenticated user ID
            $validated['user_id'] = $request->user()->id;

            // Use 'title' as 'name' for backward compatibility
            if (isset($validated['title']) && !isset($validated['name'])) {
                $validated['name'] = $validated['title'];
            }

            // Store address data in both fields for compatibility
            if (isset($validated['address'])) {
                $validated['address_data'] = $validated['address'];
                $validated['zip'] = $validated['address']['zip'] ?? null;
                $validated['address'] = $validated['address']['street'] ?? null;
            }

            // Geocode the address if we have address data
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

            // Store attributes in custom_attributes field
            if (isset($validated['attributes'])) {
                $validated['custom_attributes'] = $validated['attributes'];
            }

            // Generate slug if not provided
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();
            }

            // Always create as draft - users must submit for review
            $validated['status'] = 'draft';

            // Create estate
            $estate = Estate::create($validated);

            // Load relationships
            $estate->load(['category', 'location', 'user']);

            return response()->json([
                'success' => true,
                'message' => 'Ingatlan sikeresen létrehozva piszkozatként!',
                'property' => $estate
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Estate creation error: ' . $e->getMessage(), [
                'user_id' => $request->user()->id ?? null,
                'data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Hiba történt az ingatlan létrehozása során.',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($estate): EstateResource
    {
        // Try to find by slug first (if it contains hyphens), then by ID
        $estateModel = Estate::with(['category', 'subcategory', 'location', 'user', 'highlightTypes'])
            ->where(function ($query) use ($estate) {
                // If the parameter contains hyphens, it's likely a slug
                if (str_contains($estate, '-')) {
                    $query->where('slug', $estate);
                } else {
                    // Otherwise treat as ID
                    $query->where('id', $estate);
                }
            })
            ->firstOrFail();

        // Only show approved estates to public
        // UNLESS:
        // - User is the owner
        // - User is an admin
        if ($estateModel->status !== 'approved') {
            $user = request()->user();

            // Not logged in = can't see non-approved estates
            if (!$user) {
                abort(404, 'Estate not found');
            }

            // Check if user is admin or owner
            $isOwner = $user->id === $estateModel->user_id;
            $isAdmin = $user->role === 'admin';

            if (!$isOwner && !$isAdmin) {
                abort(404, 'Estate not found');
            }
        }

        return new EstateResource($estateModel);
    }

    /**
     * Get single estate for authenticated user (for editing)
     */
    public function showForUser($id): \Illuminate\Http\JsonResponse
    {
        $user = request()->user();

        $estate = Estate::where('id', $id)
            ->where('user_id', $user->id)
            ->with(['category', 'subcategory', 'location', 'user', 'highlightTypes'])
            ->firstOrFail();

        return response()->json($estate);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EstateRequest $request, $estateId): \Illuminate\Http\JsonResponse
    {
        Log::info('Estate update called', [
            'estate_id' => $estateId,
            'user_id' => $request->user()->id,
            'is_admin' => $request->user()->isAdmin(),
            'request_data' => $request->all()
        ]);

        // Fetch the estate by ID
        $estate = Estate::findOrFail($estateId);

        // Verify ownership (admins can update any estate)
        if ($estate->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Nincs jogosultságod módosítani ezt a hirdetést.'
            ], 403);
        }

        try {
            $validated = $request->validated();

            // NEVER allow users to change status through update endpoint
            // Status can only be changed through specific endpoints:
            // - submitForReview() for draft -> pending_review
            // - cancelReview() for pending_review -> draft
            // - approve()/reject() for admin only
            unset($validated['status']);

            // Capture old data for revision history
            $oldData = $estate->only([
                'name',
                'title',
                'description',
                'price',
                'price_type',
                'currency',
                'listing_type',
                'category_id',
                'subcategory_id',
                'location_id',
                'address',
                'address_data',
                'photos',
                'custom_attributes',
                'floor_plan_data',
                'youtube_url',
            ]);

            // Use 'title' as 'name' for backward compatibility
            if (isset($validated['title']) && !isset($validated['name'])) {
                $validated['name'] = $validated['title'];
            }

            // Handle address data - support both nested array format and flat format (admin panel)
            if (isset($validated['address']) && is_array($validated['address'])) {
                // Nested address format from mobile/web app
                $validated['address_data'] = $validated['address'];
                $validated['zip'] = $validated['address']['zip'] ?? null;
                $validated['address'] = $validated['address']['street'] ?? null;
            } elseif (isset($validated['zip_code']) || isset($validated['house_number']) || isset($validated['latitude']) || isset($validated['longitude'])) {
                // Flat format from admin panel - build address_data from flat fields
                $addressData = $estate->address_data ?? [];

                // Update address_data with flat fields if provided
                if (isset($validated['zip_code'])) {
                    $addressData['zip'] = $validated['zip_code'];
                    $validated['zip'] = $validated['zip_code'];
                    unset($validated['zip_code']);
                }
                if (isset($validated['address']) && is_string($validated['address'])) {
                    $addressData['street'] = $validated['address'];
                }
                if (isset($validated['house_number'])) {
                    $addressData['house_number'] = $validated['house_number'];
                    unset($validated['house_number']);
                }
                if (isset($validated['latitude'])) {
                    $addressData['coordinates']['lat'] = (float) $validated['latitude'];
                    unset($validated['latitude']);
                }
                if (isset($validated['longitude'])) {
                    $addressData['coordinates']['lng'] = (float) $validated['longitude'];
                    unset($validated['longitude']);
                }
                if (isset($validated['show_address_on_map'])) {
                    $showOnMap = filter_var($validated['show_address_on_map'], FILTER_VALIDATE_BOOLEAN);
                    $showExact = isset($validated['show_exact_address']) && filter_var($validated['show_exact_address'], FILTER_VALIDATE_BOOLEAN);

                    if (!$showOnMap) {
                        $addressData['display_mode'] = 'hidden';
                    } elseif ($showExact) {
                        $addressData['display_mode'] = 'exact';
                    } else {
                        $addressData['display_mode'] = 'street';
                    }
                    unset($validated['show_address_on_map']);
                    unset($validated['show_exact_address']);
                }

                if (!empty($addressData)) {
                    $validated['address_data'] = $addressData;
                }
            }

            // Geocode address if address data changed and no manual coordinates were provided
            $addressChanged = isset($validated['address_data']) || isset($validated['address']) || isset($validated['location_id']);
            $manualCoordsProvided = isset($request->latitude) || isset($request->longitude);

            if ($addressChanged && !$manualCoordsProvided) {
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

            // Store attributes in custom_attributes field
            if (isset($validated['attributes'])) {
                $validated['custom_attributes'] = $validated['attributes'];
                unset($validated['attributes']);
            }

            // If estate is approved and user is NOT admin, set admin_review_status back to pending for re-review
            // Admins can modify approved estates without triggering re-review
            if ($estate->status === 'approved' && !$request->user()->isAdmin()) {
                $validated['admin_review_status'] = 'pending';
            }

            // Handle deleted photos
            if (isset($validated['deleted_photos']) && is_array($validated['deleted_photos'])) {
                $currentPhotos = $estate->photos ?? [];
                $deletedPhotoIds = array_map('intval', $validated['deleted_photos']);

                // Filter out deleted photos
                $updatedPhotos = array_values(array_filter($currentPhotos, function ($photo) use ($deletedPhotoIds) {
                    $photoId = is_array($photo) ? ($photo['id'] ?? null) : null;
                    return $photoId === null || !in_array($photoId, $deletedPhotoIds);
                }));

                $validated['photos'] = $updatedPhotos;
                unset($validated['deleted_photos']);

                Log::info('Photos after deletion', ['deleted_ids' => $deletedPhotoIds, 'remaining_photos' => count($updatedPhotos)]);
            }

            // Update estate
            Log::info('About to update estate', ['validated' => $validated]);
            $updateResult = $estate->update($validated);
            Log::info('Estate update result', ['result' => $updateResult, 'estate_id' => $estate->id]);

            // Capture new data after update
            $newData = $estate->fresh()->only([
                'name',
                'title',
                'description',
                'price',
                'price_type',
                'currency',
                'listing_type',
                'category_id',
                'subcategory_id',
                'location_id',
                'address',
                'address_data',
                'photos',
                'custom_attributes',
                'floor_plan_data',
                'youtube_url',
            ]);

            // Create revision history (wrapped in try-catch to not block update)
            try {
                \App\Modules\Estates\Models\EstateRevision::createRevision(
                    $estate,
                    $oldData,
                    $newData,
                    'updated',
                    'User updated estate details',
                    $request->user()->id
                );
            } catch (\Exception $revisionError) {
                \Log::warning('Failed to create estate revision', [
                    'estate_id' => $estate->id,
                    'error' => $revisionError->getMessage(),
                ]);
            }

            // Handle approve flag (admin only) - approve estate after update
            $approved = false;
            if ($request->boolean('approve') && $request->user()->isAdmin()) {
                $estate->refresh();

                if (in_array($estate->status, ['draft', 'pending_review', 'rejected'])) {
                    // Direct approval from draft/pending/rejected
                    $estate->update([
                        'status' => 'approved',
                        'reviewed_at' => now(),
                        'published_at' => now(),
                        'reviewed_by' => $request->user()->id,
                        'rejection_reason' => null,
                        'admin_review_status' => 'approved',
                        'admin_reviewed_at' => now(),
                        'admin_reviewed_by' => $request->user()->id,
                    ]);
                    $approved = true;

                    // Send approval email
                    if ($estate->user && $estate->user->email) {
                        try {
                            \Illuminate\Support\Facades\Mail::to($estate->user->email)->send(
                                new \App\Mail\EstateApprovedEmail($estate, $estate->user)
                            );
                        } catch (\Exception $e) {
                            \Log::error('Estate approval email failed: ' . $e->getMessage());
                        }
                    }
                } elseif ($estate->status === 'approved' && $estate->admin_review_status === 'pending') {
                    // Admin re-review approval
                    $estate->update([
                        'admin_review_status' => 'approved',
                        'admin_reviewed_at' => now(),
                        'admin_reviewed_by' => $request->user()->id,
                    ]);
                    $approved = true;
                }
                // If already approved and admin_review_status is already approved, no action needed
            }

            // Load relationships
            $estate->load(['category', 'subcategory', 'location', 'user']);

            // Build success message
            $message = $approved ? 'Hirdetés sikeresen mentve és ellenőrizve!' : 'Hirdetés sikeresen frissítve!';
            if ($estate->status === 'approved' && !$request->user()->isAdmin()) {
                $message .= ' Az ingatlan újra felülvizsgálatra vár az admin részéről.';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'property' => $estate
            ]);

        } catch (\Exception $e) {
            \Log::error('Estate update error: ' . $e->getMessage(), [
                'estate_id' => $estate->id,
                'user_id' => $request->user()->id,
                'data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Hiba történt a frissítés során.',
            ], 500);
        }
    }

    /**
     * Submit estate for admin review
     */
    public function submitForReview(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        $estate = Estate::findOrFail($estateId);

        // Verify ownership
        if ($estate->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Nincs jogosultságod ehhez a művelethez.',
            ], 403);
        }

        // Check if can be submitted
        if (!$estate->canBeSubmitted()) {
            $errors = [];

            if ($estate->status !== 'draft') {
                $errors[] = 'Csak piszkozat állapotú hirdetések küldhetők felülvizsgálatra.';
            }

            if (!$estate->isComplete()) {
                if (empty($estate->name)) $errors[] = 'A hirdetés címe kötelező.';
                if (empty($estate->description)) $errors[] = 'A leírás kötelező.';
                if (strlen($estate->description) < 50) $errors[] = 'A leírásnak legalább 50 karakter hosszúnak kell lennie.';
                if (empty($estate->price)) $errors[] = 'Az ár kötelező.';
                if (empty($estate->listing_type)) $errors[] = 'A hirdetés típusa kötelező.';
                if (empty($estate->location_id)) $errors[] = 'A helyszín kötelező.';
                if (empty($estate->category_id)) $errors[] = 'A kategória kötelező.';
                if (empty($estate->photos) || count($estate->photos) === 0) $errors[] = 'Legalább egy fénykép szükséges.';
            }

            return response()->json([
                'success' => false,
                'message' => 'A hirdetés nem küldhető be felülvizsgálatra.',
                'errors' => $errors,
            ], 422);
        }

        // Submit for review (automatically goes live)
        if ($estate->submitForReview()) {
            // Set admin review status to pending
            $estate->update([
                'admin_review_status' => 'pending',
            ]);

            // Reload estate to get updated status and published_at
            $estate = $estate->fresh(['category', 'location', 'user']);

            // Send confirmation email to user
            try {
                Mail::to($user->email)->send(new EstateUploadedEmail($estate, $user));
            } catch (\Exception $e) {
                \Log::error('Estate uploaded email failed: ' . $e->getMessage());
            }

            // Send notification email to info@inki.hu
            try {
                Mail::to('info@inki.hu')->send(new \App\Mail\AdminNewEstatePublishedEmail($estate, $user));
            } catch (\Exception $e) {
                \Log::error('Admin new estate published email failed: ' . $e->getMessage());
            }

            // Send Slack notification (automatically went live)
            try {
                $slackService = new SlackNotificationService();
                $slackService->notifyEstatePublished($estate, $user);
            } catch (\Exception $e) {
                \Log::error('Slack notification failed: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Hirdetésed sikeresen élőbe került!',
                'property' => $estate,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Hiba történt a beküldés során.',
        ], 500);
    }

    /**
     * Cancel review submission
     */
    public function cancelReview(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        $estate = Estate::findOrFail($estateId);

        // Verify ownership
        if ($estate->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Nincs jogosultságod ehhez a művelethez.',
            ], 403);
        }

        // Check if can cancel
        if ($estate->status !== 'pending_review') {
            return response()->json([
                'success' => false,
                'message' => 'Csak felülvizsgálat alatt álló hirdetések visszavonhatók.',
            ], 422);
        }

        // Cancel review
        if ($estate->cancelReview()) {
            return response()->json([
                'success' => true,
                'message' => 'Felülvizsgálat sikeresen visszavonva!',
                'property' => $estate->fresh(['category', 'location', 'user']),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Hiba történt a visszavonás során.',
        ], 500);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($estateId): Response
    {
        $estate = Estate::findOrFail($estateId);
        $estate->delete();
        return response()->noContent();
    }

    /**
     * Upload photos for an estate
     */
    public function uploadPhotos(\Illuminate\Http\Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        // Fetch the estate by ID
        $estate = Estate::findOrFail($estateId);

        // Verify ownership
        if ($estate->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Nincs jogosultságod módosítani ezt a hirdetést.'
            ], 403);
        }

        $request->validate([
            'photos' => 'required|array|max:20',
            'photos.*' => 'required|file|image|mimes:jpeg,png,jpg,webp|max:102400', // 100MB max per image
        ]);

        try {
            $uploadedPhotos = [];
            $photos = $estate->photos ?? [];

            foreach ($request->file('photos') as $photo) {
                // Upload to media system
                $mediaController = new \App\Modules\Media\Http\Controllers\MediaController();

                // Create a new request for media upload
                $mediaRequest = new \Illuminate\Http\Request();
                $mediaRequest->files->set('file', $photo);
                $mediaRequest->merge([
                    'collection' => 'estate_images',
                    'mediable_type' => Estate::class,
                    'mediable_id' => $estate->id
                ]);
                $mediaRequest->setUserResolver($request->getUserResolver());

                $response = $mediaController->upload($mediaRequest);
                $responseData = json_decode($response->getContent(), true);

                if ($responseData['success']) {
                    $uploadedPhotos[] = $responseData['data'];
                    $photos[] = [
                        'id' => $responseData['data']['id'],
                        'url' => $responseData['data']['url'],
                        'name' => $responseData['data']['name'],
                        'order' => count($photos)
                    ];
                }
            }

            // Update estate photos
            $estate->update(['photos' => $photos]);
            $estate->load(['category', 'subcategory', 'location', 'user']);

            return response()->json([
                'success' => true,
                'message' => count($uploadedPhotos) . ' fotó sikeresen feltöltve!',
                'photos' => $photos,
                'property' => $estate
            ]);

        } catch (\Exception $e) {
            \Log::error('Photo upload error: ' . $e->getMessage(), [
                'estate_id' => $estate->id,
                'user_id' => $request->user()->id
            ]);

            return response()->json([
                'message' => 'Hiba történt a fotók feltöltése során.',
            ], 500);
        }
    }

    /**
     * Delete a photo from an estate
     */
    public function deletePhoto(\Illuminate\Http\Request $request, $estateId, $photoId): \Illuminate\Http\JsonResponse
    {
        // Fetch the estate by ID
        $estate = Estate::findOrFail($estateId);

        // Verify ownership
        if ($estate->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Nincs jogosultságod módosítani ezt a hirdetést.'
            ], 403);
        }

        try {
            $photos = $estate->photos ?? [];

            // Find and remove the photo
            $photos = array_values(array_filter($photos, function($photo) use ($photoId) {
                return $photo['id'] != $photoId;
            }));

            // Reorder remaining photos
            foreach ($photos as $index => &$photo) {
                $photo['order'] = $index;
            }

            // Update estate
            $estate->update(['photos' => $photos]);

            // Delete from media system
            $media = \App\Modules\Media\Models\Media::find($photoId);
            if ($media) {
                $media->forceDelete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Fotó sikeresen törölve!',
                'photos' => $photos
            ]);

        } catch (\Exception $e) {
            \Log::error('Photo delete error: ' . $e->getMessage(), [
                'estate_id' => $estate->id,
                'photo_id' => $photoId
            ]);

            return response()->json([
                'message' => 'Hiba történt a fotó törlése során.',
            ], 500);
        }
    }

    /**
     * Reorder estate photos
     */
    public function reorderPhotos(\Illuminate\Http\Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        // Fetch the estate by ID
        $estate = Estate::findOrFail($estateId);

        // Verify ownership
        if ($estate->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Nincs jogosultságod módosítani ezt a hirdetést.'
            ], 403);
        }

        $request->validate([
            'photos' => 'required|array',
            'photos.*.id' => 'required|integer',
            'photos.*.order' => 'required|integer'
        ]);

        try {
            $photos = $request->photos;

            // Sort by order
            usort($photos, function($a, $b) {
                return $a['order'] - $b['order'];
            });

            // Update estate
            $estate->update(['photos' => $photos]);

            return response()->json([
                'success' => true,
                'message' => 'Fotók sorrendje frissítve!',
                'photos' => $photos
            ]);

        } catch (\Exception $e) {
            \Log::error('Photo reorder error: ' . $e->getMessage(), [
                'estate_id' => $estate->id
            ]);

            return response()->json([
                'message' => 'Hiba történt a sorrend frissítése során.',
            ], 500);
        }
    }

    /**
     * Upload floor plan image for an estate
     */
    public function uploadFloorPlan(\Illuminate\Http\Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        // Fetch the estate by ID
        $estate = Estate::findOrFail($estateId);

        // Verify ownership
        if ($estate->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Nincs jogosultságod módosítani ezt a hirdetést.'
            ], 403);
        }

        $request->validate([
            'floor_plan' => 'required|file|image|mimes:jpeg,png,jpg,webp|max:10240', // 10MB max
        ]);

        try {
            $floorPlanFile = $request->file('floor_plan');

            // Delete existing floor plan if exists
            if ($estate->floor_plan_data && isset($estate->floor_plan_data['id'])) {
                $oldMedia = \App\Modules\Media\Models\Media::find($estate->floor_plan_data['id']);
                if ($oldMedia) {
                    $oldMedia->forceDelete();
                }
            }

            // Upload to media system
            $mediaController = new \App\Modules\Media\Http\Controllers\MediaController();

            // Create a new request for media upload
            $mediaRequest = new \Illuminate\Http\Request();
            $mediaRequest->files->set('file', $floorPlanFile);
            $mediaRequest->merge([
                'collection' => 'estate_floor_plans',
                'mediable_type' => Estate::class,
                'mediable_id' => $estate->id
            ]);
            $mediaRequest->setUserResolver($request->getUserResolver());

            $response = $mediaController->upload($mediaRequest);
            $responseData = json_decode($response->getContent(), true);

            if ($responseData['success']) {
                $floorPlanData = [
                    'id' => $responseData['data']['id'],
                    'url' => $responseData['data']['url'],
                    'name' => $responseData['data']['name'],
                    'type' => 'image'
                ];

                // Update estate floor plan data
                $estate->update(['floor_plan_data' => $floorPlanData]);
                $estate->load(['category', 'subcategory', 'location', 'user']);

                return response()->json([
                    'success' => true,
                    'message' => 'Alaprajz sikeresen feltöltve!',
                    'floor_plan' => $floorPlanData,
                    'property' => $estate
                ]);
            }

            return response()->json([
                'message' => 'Hiba történt az alaprajz feltöltése során.'
            ], 500);

        } catch (\Exception $e) {
            \Log::error('Floor plan upload error: ' . $e->getMessage(), [
                'estate_id' => $estate->id,
                'user_id' => $request->user()->id
            ]);

            return response()->json([
                'message' => 'Hiba történt az alaprajz feltöltése során.',
            ], 500);
        }
    }

    /**
     * Delete floor plan image from an estate
     */
    public function deleteFloorPlan(\Illuminate\Http\Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        // Fetch the estate by ID
        $estate = Estate::findOrFail($estateId);

        // Verify ownership
        if ($estate->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Nincs jogosultságod módosítani ezt a hirdetést.'
            ], 403);
        }

        try {
            $floorPlanData = $estate->floor_plan_data;

            if (!$floorPlanData || !isset($floorPlanData['id'])) {
                return response()->json([
                    'message' => 'Nincs alaprajz kép a hirdetésen.'
                ], 404);
            }

            // Delete from media system
            $media = \App\Modules\Media\Models\Media::find($floorPlanData['id']);
            if ($media) {
                $media->forceDelete();
            }

            // Update estate - clear floor plan data
            $estate->update(['floor_plan_data' => null]);

            return response()->json([
                'success' => true,
                'message' => 'Alaprajz sikeresen törölve!'
            ]);

        } catch (\Exception $e) {
            \Log::error('Floor plan delete error: ' . $e->getMessage(), [
                'estate_id' => $estate->id,
                'user_id' => $request->user()->id
            ]);

            return response()->json([
                'message' => 'Hiba történt az alaprajz törlése során.',
            ], 500);
        }
    }

    /**
     * Get all estates with advanced filtering (Admin only)
     */
    public function adminIndex(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = Estate::query()
            ->with(['category', 'subcategory.attributes', 'location', 'user.profilePicture', 'highlightTypes']);

        // Filter by user ID - if provided, return ALL estates for user (including soft-deleted)
        // Skip other status filters when filtering by user
        if ($userId = $request->query('user_id')) {
            $query->withTrashed()->where('user_id', $userId);
        } elseif ($status = $request->query('status')) {
            // Filter by status if provided
            $query->where('status', $status);

            // If filtering by "approved" status, only show admin-reviewed estates
            // Include NULL admin_review_status for backwards compatibility (old estates)
            if ($status === 'approved') {
                $query->where(function($q) {
                    $q->whereIn('admin_review_status', ['approved', 'suggestions_sent'])
                      ->orWhereNull('admin_review_status');
                });
            }
        } else {
            // If no status filter (showing "all"), exclude ONLY pending admin review estates
            // Include all other estates including approved with NULL admin_review_status
            $query->where(function($q) {
                $q->where('status', '!=', 'approved')
                  ->orWhere(function($subQ) {
                      $subQ->where('status', 'approved')
                           ->where(function($adminQ) {
                               $adminQ->where('admin_review_status', '!=', 'pending')
                                      ->orWhereNull('admin_review_status');
                           });
                  });
            });
        }

        // Filter by name (search in estate name)
        if ($name = $request->query('name')) {
            $query->where('name', 'like', '%' . $name . '%');
        }

        // Filter by category
        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // Filter by location
        if ($locationId = $request->query('location_id')) {
            $query->where('location_id', $locationId);
        }

        // Filter by price range
        if ($priceMin = $request->query('price_min')) {
            $query->where('price', '>=', $priceMin);
        }
        if ($priceMax = $request->query('price_max')) {
            $query->where('price', '<=', $priceMax);
        }

        // Filter by user email
        if ($userEmail = $request->query('user_email')) {
            $query->whereHas('user', function($q) use ($userEmail) {
                $q->where('email', 'like', '%' . $userEmail . '%');
            });
        }

        // Filter by published date range
        if ($publishedFrom = $request->query('published_from')) {
            $query->where('published_at', '>=', $publishedFrom . ' 00:00:00');
        }
        if ($publishedTo = $request->query('published_to')) {
            $query->where('published_at', '<=', $publishedTo . ' 23:59:59');
        }

        // Sorting
        $sortBy = $request->query('sort_by', 'created_at');
        $sortOrder = in_array(strtolower($request->query('sort_order', 'desc')), ['asc', 'desc']) ? $request->query('sort_order', 'desc') : 'desc';

        // Validate sort fields
        $allowedSortFields = ['created_at', 'published_at', 'price', 'name'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Pagination
        $perPage = $request->query('per_page', 50);
        $perPage = min($perPage, 100); // Max 100 per page
        $estates = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $estates->items(),
            'total' => $estates->total(),
            'per_page' => $estates->perPage(),
            'current_page' => $estates->currentPage(),
            'last_page' => $estates->lastPage(),
        ]);
    }

    /**
     * Show single estate for admin (Admin only)
     */
    public function showForAdmin($id): \Illuminate\Http\JsonResponse
    {
        $estate = Estate::where('id', $id)
            ->with([
                'category',
                'subcategory.attributes', // Load subcategory attributes with their definitions
                'location',
                'user.profilePicture',
                'reviewer',
                'highlightTypes'
            ])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'estate' => $estate
        ]);
    }

    /**
     * Get all estates pending review (Admin only)
     */
    public function getPendingReview(Request $request): \Illuminate\Http\JsonResponse
    {
        $estates = Estate::pendingReview()
            ->with(['category', 'subcategory.attributes', 'location', 'user.profilePicture', 'highlightTypes'])
            ->orderBy('submitted_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $estates,
            'total' => $estates->count(),
        ]);
    }

    /**
     * Approve an estate (Admin only)
     */
    public function approve(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $admin = $request->user();
        $estate = Estate::findOrFail($estateId);

        if ($estate->status !== 'pending_review') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending estates can be approved.',
            ], 422);
        }

        if ($estate->approve($admin->id)) {
            // Reload estate with user relationship
            $estate = $estate->fresh(['category', 'location', 'user', 'reviewer']);

            // Send approval email to property owner
            if ($estate->user && $estate->user->email) {
                try {
                    Mail::to($estate->user->email)->send(
                        new EstateApprovedEmail($estate, $estate->user)
                    );
                } catch (\Exception $e) {
                    \Log::error('Estate approval email failed: ' . $e->getMessage());
                }
            }

            // In-app notification
            if ($estate->user_id) {
                \App\Models\Notification::send(
                    $estate->user_id,
                    'estate_approved',
                    'Hirdetés jóváhagyva',
                    ($estate->name ?? 'Ingatlan') . ' hirdetése sikeresen jóváhagyásra került.',
                    null,
                    ['estate_id' => $estate->id],
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Estate approved successfully!',
                'property' => $estate,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to approve estate.',
        ], 500);
    }

    /**
     * Reject an estate with reason (Admin only)
     */
    public function reject(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10|max:1000',
        ]);

        $admin = $request->user();
        $estate = Estate::findOrFail($estateId);

        if ($estate->status !== 'pending_review') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending estates can be rejected.',
            ], 422);
        }

        \Log::info('Attempting to reject estate', [
            'estate_id' => $estate->id,
            'user_id' => $estate->user_id,
            'status' => $estate->status,
            'admin_id' => $admin->id,
        ]);

        if ($estate->reject($admin->id, $validated['rejection_reason'])) {
            \Log::info('Estate rejected successfully, preparing to send email');

            // Get user directly from database to ensure it's loaded
            $user = User::find($estate->user_id);
            \Log::info('User loaded', ['user_id' => $user ? $user->id : null, 'email' => $user ? $user->email : null]);

            // Reload estate with relationships
            $estate = $estate->fresh(['category', 'location', 'user', 'reviewer']);

            // Send rejection email to property owner
            if ($user && $user->email) {
                \Log::info('Attempting to send rejection email to: ' . $user->email);
                try {
                    Mail::to($user->email)->send(
                        new EstateRejectedEmail($estate, $user, $validated['rejection_reason'])
                    );
                    \Log::info('Rejection email sent successfully to: ' . $user->email);
                } catch (\Exception $e) {
                    \Log::error('Estate rejection email failed: ' . $e->getMessage(), [
                        'exception' => get_class($e),
                        'trace' => $e->getTraceAsString(),
                    ]);
                }
            } else {
                \Log::warning('Cannot send email - user or email missing', [
                    'user_exists' => $user !== null,
                    'email_exists' => $user && $user->email ? true : false,
                ]);
            }

            // In-app notification
            if ($estate->user_id) {
                \App\Models\Notification::send(
                    $estate->user_id,
                    'estate_rejected',
                    'Hirdetés elutasítva',
                    ($estate->name ?? 'Ingatlan') . ' hirdetése elutasításra került. Ok: ' . $validated['rejection_reason'],
                    null,
                    ['estate_id' => $estate->id, 'reason' => $validated['rejection_reason']],
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Estate rejected successfully!',
                'property' => $estate,
            ]);
        }

        \Log::error('Estate reject() method returned false');

        return response()->json([
            'success' => false,
            'message' => 'Failed to reject estate.',
        ], 500);
    }

    /**
     * Return an approved estate back to draft status (Admin only)
     */
    public function returnToDraft(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|min:10|max:1000',
        ]);

        $admin = $request->user();
        $estate = Estate::findOrFail($estateId);

        if ($estate->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Only approved estates can be returned to draft.',
            ], 422);
        }

        // Update estate status
        $estate->status = 'draft';
        $estate->rejection_reason = $validated['reason'];
        $estate->reviewed_by = $admin->id;
        $estate->reviewed_at = now();
        $estate->save();

        // Get user
        $user = User::find($estate->user_id);

        // Reload estate with relationships
        $estate = $estate->fresh(['category', 'location', 'user', 'reviewer']);

        // Send email notification to property owner
        if ($user && $user->email) {
            try {
                // We'll create this mail class next
                Mail::to($user->email)->send(
                    new \App\Mail\EstateReturnedToDraftEmail($estate, $user, $validated['reason'])
                );
            } catch (\Exception $e) {
                \Log::error('Estate returned to draft email failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Estate returned to draft successfully!',
            'property' => $estate,
        ]);
    }

    /**
     * Permanently delete an estate (Admin only)
     */
    public function forceDelete(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $admin = $request->user();
        $estate = Estate::withTrashed()->findOrFail($estateId);

        // Log the deletion
        \Log::info('Admin permanently deleting estate', [
            'estate_id' => $estate->id,
            'estate_name' => $estate->name,
            'admin_id' => $admin->id,
            'admin_email' => $admin->email,
        ]);

        // Force delete (permanent removal)
        $estate->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Estate permanently deleted!',
        ]);
    }

    /**
     * Flag photos as inappropriate (Admin only)
     */
    public function flagPhotos(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'photo_indexes' => 'required|array',
            'photo_indexes.*' => 'integer|min:0',
            'reason' => 'required|string|min:10|max:500',
        ]);

        $estate = Estate::findOrFail($estateId);
        $admin = $request->user();

        // Create flagged photos array
        $flaggedPhotos = [];
        foreach ($validated['photo_indexes'] as $index) {
            $flaggedPhotos[] = [
                'index' => $index,
                'reason' => $validated['reason'],
                'flagged_by' => $admin->id,
                'flagged_at' => now()->toDateTimeString(),
            ];
        }

        $estate->flagged_photos = $flaggedPhotos;
        $estate->save();

        // Get user
        $user = User::find($estate->user_id);

        // Send email notification
        if ($user && $user->email) {
            try {
                Mail::to($user->email)->send(
                    new \App\Mail\PhotosFlaggedEmail($estate, $user, $flaggedPhotos)
                );
            } catch (\Exception $e) {
                \Log::error('Photos flagged email failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Photos flagged successfully!',
            'flagged_photos' => $flaggedPhotos,
        ]);
    }

    /**
     * Clear flagged photos (Admin only)
     */
    public function clearFlaggedPhotos(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $estate = Estate::findOrFail($estateId);
        $estate->flagged_photos = null;
        $estate->save();

        return response()->json([
            'success' => true,
            'message' => 'Flagged photos cleared!',
        ]);
    }

    /**
     * Remove/archive an estate and record removal statistics.
     *
     * @param RemoveEstateRequest $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function remove(RemoveEstateRequest $request, $id)
    {
        // Find the estate
        $estate = Estate::findOrFail($id);

        // Check ownership
        if ($estate->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden',
                'error' => 'You are not authorized to remove this property'
            ], 403);
        }

        $validated = $request->validated();

        DB::beginTransaction();
        try {
            // Calculate statistics
            $originalPrice = $estate->price;
            $finalPrice = $validated['final_price'] ?? null;
            $priceDifference = $finalPrice ? ($finalPrice - $originalPrice) : null;
            $priceChangePercentage = ($finalPrice && $originalPrice > 0)
                ? (($finalPrice - $originalPrice) / $originalPrice) * 100
                : null;

            $createdAt = Carbon::parse($estate->created_at);
            $daysListed = $createdAt->diffInDays(Carbon::now());

            // Create removal statistics record
            $statistic = EstateRemovalStatistic::create([
                'estate_id' => $estate->id,
                'user_id' => Auth::id(),
                'original_price' => $originalPrice,
                'listing_type' => $estate->listing_type,
                'category_id' => $estate->category_id,
                'location_id' => $estate->location_id,
                'removal_reason' => $validated['reason'],
                'final_price' => $finalPrice,
                'notes' => $validated['notes'] ?? null,
                'price_difference' => $priceDifference,
                'price_change_percentage' => $priceChangePercentage,
                'days_listed' => $daysListed,
                'removed_at' => Carbon::now()
            ]);

            // Soft delete the estate
            $estate->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'A hirdetés sikeresen el lett távolítva.',
                'data' => [
                    'estate_id' => $estate->id,
                    'removed_at' => $statistic->removed_at,
                    'statistics' => [
                        'original_price' => $originalPrice,
                        'final_price' => $finalPrice,
                        'price_difference' => $priceDifference,
                        'price_change_percentage' => $priceChangePercentage ? round($priceChangePercentage, 2) : null,
                        'days_listed' => $daysListed,
                        'reason' => $validated['reason']
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Estate removal failed', [
                'estate_id' => $id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while removing the property',
            ], 500);
        }
    }

    /**
     * Set estate as featured (Admin only)
     */
    public function setFeatured(\App\Modules\Estates\Http\Requests\SetFeaturedRequest $request, Estate $estate): \Illuminate\Http\JsonResponse
    {
        $estate->update([
            'is_featured' => true,
            'featured_from' => $request->input('featured_from', now()),
            'featured_until' => $request->input('featured_until'),
            'featured_order' => $request->input('featured_order', 0),
            'featured_by' => auth()->id(),
            'featured_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ingatlan sikeresen kiemeltté téve',
            'data' => new EstateResource($estate->fresh(['category', 'subcategory', 'location', 'user', 'featuredBy'])),
        ]);
    }

    /**
     * Remove featured status from estate (Admin only)
     */
    public function removeFeatured(Estate $estate): \Illuminate\Http\JsonResponse
    {
        $estate->update([
            'is_featured' => false,
            'featured_from' => null,
            'featured_until' => null,
            'featured_order' => 0,
            'featured_by' => null,
            'featured_at' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kiemelt státusz eltávolítva',
            'data' => new EstateResource($estate->fresh(['category', 'subcategory', 'location', 'user'])),
        ]);
    }

    /**
     * Get all featured estates (Admin only)
     * Új rendszer: estate_highlights kapcsoló tábla alapján
     * Use ?type=homepage or ?type=central to filter by specific highlight type
     * Without type parameter, returns all estates with any highlight type
     */
    public function getFeaturedAdmin(Request $request): AnonymousResourceCollection
    {
        $highlightType = $request->query('type'); // 'homepage', 'central', or null

        $query = Estate::query()
            ->with(['category', 'subcategory', 'location', 'user', 'highlightTypes']);

        if ($highlightType) {
            // Specific highlight type filter
            $query->whereHas('highlightTypes', function ($q) use ($highlightType) {
                $q->where('highlight_types.slug', $highlightType);
            });

            // Order by featured_order for this specific type
            $query->orderByRaw('(
                SELECT featured_order
                FROM estate_highlights
                WHERE estate_highlights.estate_id = estates.id
                AND estate_highlights.highlight_type_id = (
                    SELECT id FROM highlight_types WHERE slug = ?
                )
                LIMIT 1
            ) ASC', [$highlightType]);
        } else {
            // No type specified - return all estates with ANY highlight type
            $query->whereHas('highlightTypes');

            // Order by the minimum featured_order across all highlight types
            $query->orderByRaw('(
                SELECT MIN(featured_order)
                FROM estate_highlights
                WHERE estate_highlights.estate_id = estates.id
            ) ASC');
        }

        // Filter by active_only if requested
        if ($request->boolean('active_only', false)) {
            $query->where('status', 'approved');
        }

        $estates = $query->paginate($request->input('per_page', 15));

        return EstateResource::collection($estates);
    }

    /**
     * Update featured estates order (Admin only)
     * Updated to work with new estate_highlights pivot table
     */
    public function updateFeaturedOrder(\App\Modules\Estates\Http\Requests\UpdateFeaturedOrderRequest $request): \Illuminate\Http\JsonResponse
    {
        $orders = $request->input('orders'); // [{id: 1, order: 0}, {id: 2, order: 1}, ...]
        $highlightTypeSlug = $request->input('type', 'homepage'); // Default to homepage

        // Get the highlight type ID
        $highlightType = DB::table('highlight_types')->where('slug', $highlightTypeSlug)->first();

        if (!$highlightType) {
            return response()->json([
                'success' => false,
                'message' => 'Kiemelési típus nem található: ' . $highlightTypeSlug,
            ], 404);
        }

        $updatedCount = 0;
        $updates = [];

        foreach ($orders as $item) {
            // Update the estate_highlights pivot table
            $affected = DB::table('estate_highlights')
                ->where('estate_id', $item['id'])
                ->where('highlight_type_id', $highlightType->id)
                ->update(['featured_order' => $item['order']]);

            $updatedCount += $affected;
            $updates[] = [
                'estate_id' => $item['id'],
                'order' => $item['order'],
                'affected' => $affected
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Sorrend sikeresen frissítve',
            'updated_count' => $updatedCount,
            'highlight_type_id' => $highlightType->id,
            'updates' => $updates,
        ]);
    }

    /**
     * Get featured estates for public display
     * Új rendszer: estate_highlights kapcsoló tábla alapján
     * Use ?type=homepage or ?type=central to filter by specific highlight type
     * Without type parameter, returns all approved estates with any active highlight type
     * Use ?scope=minimal|list|full to control response size
     */
    public function getFeatured(Request $request): AnonymousResourceCollection
    {
        $limit = $request->input('limit', 6);
        $limit = min($limit, 20); // Maximum 20
        $type = $request->query('type'); // 'homepage', 'central', 'random', 'latest', or null

        $query = Estate::query()
            ->where('status', 'approved');

        // Conditional eager loading based on scope parameter
        $scope = $request->query('scope', 'list');
        $with = $this->getEagerLoadRelations($scope);
        // Always include highlightTypes for featured endpoint
        if (!in_array('highlightTypes', $with)) {
            $with[] = 'highlightTypes';
        }
        if (!empty($with)) {
            $query->with($with);
        }

        // Handle different type options
        if ($type === 'random') {
            // Random order - ONLY from homepage highlighted estates
            $query->whereHas('activeHighlightTypes', function ($q) {
                $q->where('highlight_types.slug', 'homepage');
            });
            $query->inRandomOrder();
        } elseif ($type === 'latest') {
            // Latest estates by published_at - ONLY from homepage highlighted estates
            $query->whereHas('activeHighlightTypes', function ($q) {
                $q->where('highlight_types.slug', 'homepage');
            });
            $query->orderBy('published_at', 'DESC');
        } elseif ($type) {
            // Specific highlight type filter (homepage, central, etc.) - only active ones
            $query->whereHas('activeHighlightTypes', function ($q) use ($type) {
                $q->where('highlight_types.slug', $type);
            });

            // Order by featured_order for this specific type
            $query->orderByRaw('(
                SELECT featured_order
                FROM estate_highlights
                WHERE estate_highlights.estate_id = estates.id
                AND estate_highlights.highlight_type_id = (
                    SELECT id FROM highlight_types WHERE slug = ?
                )
                LIMIT 1
            ) ASC', [$type]);
        } else {
            // No type specified - return all estates with ANY active highlight type
            $query->whereHas('activeHighlightTypes');

            // Order by the minimum featured_order across all highlight types
            $query->orderByRaw('(
                SELECT MIN(featured_order)
                FROM estate_highlights
                WHERE estate_highlights.estate_id = estates.id
            ) ASC');
        }

        $estates = $query->limit($limit)->get();

        return EstateResource::collection($estates);
    }

    /**
     * Add highlight type to estate (Admin only)
     * Accepts either highlight_type_id or highlight_type_slug
     */
    public function addHighlight(Request $request, Estate $estate): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'highlight_type_id' => 'required_without:highlight_type_slug|exists:highlight_types,id',
            'highlight_type_slug' => 'required_without:highlight_type_id|exists:highlight_types,slug',
            'featured_from' => 'nullable|date',
            'featured_until' => 'nullable|date|after:featured_from',
            'featured_order' => 'nullable|integer|min:0',
        ]);

        // Get highlight type ID (from id or slug)
        $highlightTypeId = $request->highlight_type_id;
        if (!$highlightTypeId && $request->highlight_type_slug) {
            $highlightType = DB::table('highlight_types')->where('slug', $request->highlight_type_slug)->first();
            if (!$highlightType) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kiemelési típus nem található',
                ], 404);
            }
            $highlightTypeId = $highlightType->id;
        }

        // Check if already highlighted with this type
        $existing = $estate->highlightTypes()
            ->where('highlight_type_id', $highlightTypeId)
            ->first();

        if ($existing) {
            // Update existing instead of error
            $estate->highlightTypes()->updateExistingPivot($highlightTypeId, [
                'featured_from' => $request->input('featured_from', $existing->pivot->featured_from),
                'featured_until' => $request->input('featured_until', $existing->pivot->featured_until),
                'featured_order' => $request->input('featured_order', $existing->pivot->featured_order),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Kiemelés frissítve',
                'data' => new EstateResource($estate->fresh(['category', 'subcategory', 'location', 'highlightTypes'])),
            ]);
        }

        $estate->highlightTypes()->attach($highlightTypeId, [
            'featured_from' => $request->input('featured_from', now()),
            'featured_until' => $request->input('featured_until'),
            'featured_order' => $request->input('featured_order', 0),
            'featured_by' => auth()->id(),
            'featured_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kiemelés sikeresen hozzáadva',
            'data' => new EstateResource($estate->fresh(['category', 'subcategory', 'location', 'highlightTypes'])),
        ]);
    }

    /**
     * Remove highlight type from estate (Admin only)
     * Accepts either highlight type ID or slug
     */
    public function removeHighlight(Estate $estate, $highlightTypeIdOrSlug): \Illuminate\Http\JsonResponse
    {
        // Check if it's a slug or ID
        $highlightTypeId = $highlightTypeIdOrSlug;
        if (!is_numeric($highlightTypeIdOrSlug)) {
            $highlightType = DB::table('highlight_types')->where('slug', $highlightTypeIdOrSlug)->first();
            if (!$highlightType) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kiemelési típus nem található',
                ], 404);
            }
            $highlightTypeId = $highlightType->id;
        }

        $estate->highlightTypes()->detach($highlightTypeId);

        return response()->json([
            'success' => true,
            'message' => 'Kiemelés eltávolítva',
            'data' => new EstateResource($estate->fresh(['category', 'subcategory', 'location', 'highlightTypes'])),
        ]);
    }

    /**
     * Get estates by highlight type (Admin only)
     */
    public function getEstatesByHighlightType(Request $request, $highlightTypeSlug): AnonymousResourceCollection
    {
        $query = Estate::query()
            ->withHighlightType($highlightTypeSlug)
            ->with(['category', 'subcategory', 'location', 'user', 'highlightTypes']);

        // Filter by active only
        if ($request->boolean('active_only', true)) {
            $query->where('status', 'approved');
        }

        $estates = $query->paginate($request->input('per_page', 15));

        return EstateResource::collection($estates);
    }

    /**
     * Update highlight order for specific type (Admin only)
     */
    public function updateHighlightOrder(Request $request, $highlightTypeId): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'orders' => 'required|array',
            'orders.*.estate_id' => 'required|exists:estates,id',
            'orders.*.order' => 'required|integer|min:0',
        ]);

        foreach ($request->orders as $item) {
            DB::table('estate_highlights')
                ->where('estate_id', $item['estate_id'])
                ->where('highlight_type_id', $highlightTypeId)
                ->update(['featured_order' => $item['order']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sorrend sikeresen frissítve',
        ]);
    }

    /**
     * Get pending admin review estates with advanced filtering (Admin only)
     */
    public function getPendingAdminReview(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = Estate::where('status', 'approved')
            ->where('admin_review_status', 'pending')
            ->with(['category', 'subcategory', 'location', 'user.profilePicture', 'highlightTypes']);

        // Filter by name (search in estate name)
        if ($name = $request->query('name')) {
            $query->where('name', 'like', '%' . $name . '%');
        }

        // Filter by category
        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // Filter by location
        if ($locationId = $request->query('location_id')) {
            $query->where('location_id', $locationId);
        }

        // Filter by price range
        if ($priceMin = $request->query('price_min')) {
            $query->where('price', '>=', $priceMin);
        }
        if ($priceMax = $request->query('price_max')) {
            $query->where('price', '<=', $priceMax);
        }

        // Filter by user email
        if ($userEmail = $request->query('user_email')) {
            $query->whereHas('user', function($q) use ($userEmail) {
                $q->where('email', 'like', '%' . $userEmail . '%');
            });
        }

        // Filter by published date range
        if ($publishedFrom = $request->query('published_from')) {
            $query->where('published_at', '>=', $publishedFrom . ' 00:00:00');
        }
        if ($publishedTo = $request->query('published_to')) {
            $query->where('published_at', '<=', $publishedTo . ' 23:59:59');
        }

        // Sorting
        $sortBy = $request->query('sort_by', 'published_at');
        $sortOrder = in_array(strtolower($request->query('sort_order', 'desc')), ['asc', 'desc']) ? $request->query('sort_order', 'desc') : 'desc';

        // Validate sort fields
        $allowedSortFields = ['created_at', 'published_at', 'price', 'name'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('published_at', 'desc');
        }

        // Pagination
        $perPage = $request->query('per_page', 50);
        $perPage = min($perPage, 100); // Max 100 per page
        $estates = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $estates->items(),
            'total' => $estates->total(),
            'per_page' => $estates->perPage(),
            'current_page' => $estates->currentPage(),
            'last_page' => $estates->lastPage(),
        ]);
    }

    /**
     * Approve admin review - no email, just marks as reviewed (Admin only)
     */
    public function approveAdminReview(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $admin = $request->user();
        $estate = Estate::findOrFail($estateId);

        if ($estate->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Csak élő hirdetések ellenőrizhetők.',
            ], 422);
        }

        $estate->update([
            'admin_review_status' => 'approved',
            'admin_reviewed_at' => now(),
            'admin_reviewed_by' => $admin->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hirdetés ellenőrizve és jóváhagyva!',
            'data' => $estate->fresh(['category', 'location', 'user']),
        ]);
    }

    /**
     * Send suggestions - estate stays live, sends email to user (Admin only)
     */
    public function sendAdminSuggestions(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'suggestions' => 'required|string|min:10',
        ]);

        $admin = $request->user();
        $estate = Estate::findOrFail($estateId);

        if ($estate->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Csak élő hirdetések esetén küldhetsz javaslatot.',
            ], 422);
        }

        $estate->update([
            'admin_review_status' => 'suggestions_sent',
            'admin_review_notes' => $validated['suggestions'],
            'admin_reviewed_at' => now(),
            'admin_reviewed_by' => $admin->id,
        ]);

        // Send email to user with suggestions
        try {
            Mail::to($estate->user->email)->send(new \App\Mail\EstateSuggestionsEmail($estate, $estate->user, $validated['suggestions']));
        } catch (\Exception $e) {
            \Log::error('Estate suggestions email failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Javaslatok elküldve a hirdetőnek!',
            'data' => $estate->fresh(['category', 'location', 'user']),
        ]);
    }

    /**
     * Return to draft from review - sets to draft, sends email (Admin only)
     */
    public function returnToDraftFromAdminReview(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|min:10',
        ]);

        $admin = $request->user();
        $estate = Estate::findOrFail($estateId);

        if ($estate->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Csak élő hirdetések vonhatók vissza.',
            ], 422);
        }

        $estate->update([
            'status' => 'draft',
            'admin_review_status' => 'returned_to_draft',
            'admin_review_notes' => $validated['reason'],
            'admin_reviewed_at' => now(),
            'admin_reviewed_by' => $admin->id,
            'published_at' => null,
        ]);

        // Send email to user explaining why it was returned to draft
        try {
            Mail::to($estate->user->email)->send(new \App\Mail\EstateReturnedToDraftEmail($estate, $estate->user, $validated['reason']));
        } catch (\Exception $e) {
            \Log::error('Estate returned to draft email failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Hirdetés visszavonva és piszkozatba helyezve!',
            'data' => $estate->fresh(['category', 'location', 'user']),
        ]);
    }

    /**
     * Get revision history for an estate (Admin only)
     */
    public function getRevisionHistory(Request $request, $estateId): \Illuminate\Http\JsonResponse
    {
        $estate = Estate::with(['revisions.user'])->findOrFail($estateId);

        $revisions = $estate->revisions->map(function ($revision) {
            return [
                'id' => $revision->id,
                'revision_type' => $revision->revision_type,
                'user' => $revision->user ? [
                    'id' => $revision->user->id,
                    'name' => $revision->user->name,
                    'email' => $revision->user->email,
                ] : null,
                'changes_summary' => $revision->getChangesSummary(),
                'changes' => $revision->changes,
                'notes' => $revision->notes,
                'ip_address' => $revision->ip_address,
                'created_at' => $revision->created_at->toISOString(),
                'created_at_human' => $revision->created_at->diffForHumans(),
            ];
        });

        return response()->json([
            'success' => true,
            'revisions' => $revisions,
            'estate' => [
                'id' => $estate->id,
                'name' => $estate->name,
                'status' => $estate->status,
                'admin_review_status' => $estate->admin_review_status,
            ],
        ]);
    }

    /**
     * Get counts of estates by status (Admin only)
     */
    public function counts(): \Illuminate\Http\JsonResponse
    {
        // All count excludes ONLY pending admin review (they have their own tab)
        // Includes approved estates with NULL admin_review_status (old estates)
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

        $counts = [
            'all' => $allCount,
            'pending_admin_review' => Estate::where('status', 'approved')
                ->where('admin_review_status', 'pending')
                ->count(),
            'approved' => Estate::where('status', 'approved')
                ->where(function($q) {
                    $q->whereIn('admin_review_status', ['approved', 'suggestions_sent'])
                      ->orWhereNull('admin_review_status');
                })
                ->whereNull('deleted_at')
                ->count(),
            'pending_review' => Estate::where('status', 'pending_review')->count(),
            'rejected' => Estate::where('status', 'rejected')->count(),
            'draft' => Estate::where('status', 'draft')->count(),
            'returned_to_draft' => Estate::where('status', 'draft')
                ->where('admin_review_status', 'returned_to_draft')
                ->count(),
            'archived' => Estate::onlyTrashed()->count(),
        ];

        return response()->json([
            'success' => true,
            'counts' => $counts,
        ]);
    }

    /**
     * Get old inactive estates for cleanup (Admin only)
     * Returns estates that are older than specified date and in inactive statuses
     */
    public function cleanup(Request $request): \Illuminate\Http\JsonResponse
    {
        $olderThan = $request->query('older_than');

        if (!$olderThan) {
            // Default to 1 month ago
            $olderThan = Carbon::now()->subMonth()->format('Y-m-d');
        }

        // Validate date is at least 1 month old
        $minDate = Carbon::now()->subMonth();
        $requestedDate = Carbon::parse($olderThan);

        if ($requestedDate->isAfter($minDate)) {
            return response()->json([
                'success' => false,
                'message' => 'A dátum legalább 1 hónappal korábbi kell legyen.',
            ], 422);
        }

        $query = Estate::query()
            ->with(['category', 'subcategory', 'location', 'user'])
            ->where('created_at', '<', $olderThan . ' 23:59:59');

        // Handle status filtering
        $statuses = $request->query('statuses', []);
        $singleStatus = $request->query('status');

        if ($singleStatus) {
            // Special handling for 'archived' - need to check soft-deleted
            if ($singleStatus === 'archived') {
                $query = Estate::onlyTrashed()
                    ->with(['category', 'subcategory', 'location', 'user'])
                    ->where('created_at', '<', $olderThan . ' 23:59:59');
            } elseif ($singleStatus === 'returned_to_draft') {
                $query->where('status', 'draft')
                    ->where('admin_review_status', 'returned_to_draft');
            } else {
                $query->where('status', $singleStatus);
            }
        } elseif (!empty($statuses)) {
            // Handle multiple statuses
            $hasArchived = in_array('archived', $statuses);
            $otherStatuses = array_filter($statuses, fn($s) => $s !== 'archived');
            $hasReturnedToDraft = in_array('returned_to_draft', $otherStatuses);
            $otherStatuses = array_filter($otherStatuses, fn($s) => $s !== 'returned_to_draft');

            if ($hasArchived && empty($otherStatuses) && !$hasReturnedToDraft) {
                // Only archived
                $query = Estate::onlyTrashed()
                    ->with(['category', 'subcategory', 'location', 'user'])
                    ->where('created_at', '<', $olderThan . ' 23:59:59');
            } else {
                // Mixed statuses - need to use union or complex query
                // Include soft-deleted if archived is requested
                if ($hasArchived) {
                    $query->withTrashed();
                }

                $query->where(function($q) use ($otherStatuses, $hasArchived, $hasReturnedToDraft) {
                    // Regular statuses
                    if (!empty($otherStatuses)) {
                        $q->whereIn('status', $otherStatuses);
                    }

                    // returned_to_draft is draft + admin_review_status
                    if ($hasReturnedToDraft) {
                        $q->orWhere(function($subQ) {
                            $subQ->where('status', 'draft')
                                ->where('admin_review_status', 'returned_to_draft');
                        });
                    }

                    // Archived (soft deleted)
                    if ($hasArchived) {
                        $q->orWhereNotNull('deleted_at');
                    }
                });
            }
        } else {
            // Default: all inactive statuses
            $query->withTrashed()
                ->where(function($q) {
                    $q->whereIn('status', ['draft', 'rejected'])
                        ->orWhere(function($subQ) {
                            $subQ->where('status', 'draft')
                                ->where('admin_review_status', 'returned_to_draft');
                        })
                        ->orWhereNotNull('deleted_at');
                });
        }

        // Sorting - oldest first for cleanup
        $query->orderBy('created_at', 'asc');

        // Pagination
        $perPage = min($request->query('per_page', 100), 200);
        $estates = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $estates->items(),
            'meta' => [
                'total' => $estates->total(),
                'per_page' => $estates->perPage(),
                'current_page' => $estates->currentPage(),
                'last_page' => $estates->lastPage(),
            ],
        ]);
    }

    /**
     * Bulk delete estates permanently (Admin only)
     */
    public function bulkDelete(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        $admin = $request->user();
        $ids = $validated['ids'];

        // Log the bulk deletion
        Log::info('Admin bulk deleting estates', [
            'admin_id' => $admin->id,
            'admin_email' => $admin->email,
            'estate_count' => count($ids),
            'estate_ids' => $ids,
        ]);

        // Get estates including soft-deleted ones
        $estates = Estate::withTrashed()->whereIn('id', $ids)->get();

        if ($estates->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Nem található törölhető hirdetés.',
            ], 404);
        }

        $deletedCount = 0;
        $errors = [];

        foreach ($estates as $estate) {
            try {
                // Force delete (permanent removal)
                $estate->forceDelete();
                $deletedCount++;
            } catch (\Exception $e) {
                $errors[] = [
                    'id' => $estate->id,
                    'name' => $estate->name,
                    'error' => $e->getMessage(),
                ];
                Log::error('Failed to delete estate in bulk operation', [
                    'estate_id' => $estate->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if (!empty($errors)) {
            return response()->json([
                'success' => true,
                'message' => "{$deletedCount} hirdetés törölve, " . count($errors) . " hiba történt.",
                'deleted_count' => $deletedCount,
                'errors' => $errors,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "{$deletedCount} hirdetés véglegesen törölve.",
            'deleted_count' => $deletedCount,
        ]);
    }

    /**
     * Get eager load relations based on scope parameter
     *
     * Scopes:
     * - minimal: Only IDs, no relations (for listings where only count matters)
     * - list: Essential data for list views (category, location names)
     * - full: All relations including user, highlightTypes (for detail pages)
     *
     * @param string $scope
     * @return array
     */
    private function getEagerLoadRelations(string $scope): array
    {
        switch ($scope) {
            case 'minimal':
                // No relations loaded - fastest response
                return [];

            case 'list':
                // Load essential data for listing pages + user for profile picture
                return [
                    'category:id,name,slug',
                    'subcategory:id,name,slug',
                    'location:id,name,slug',
                    'user:id,name',
                    'user.profilePicture'
                ];

            case 'full':
                // Load all relations - for detail pages
                return ['category', 'subcategory', 'location', 'user', 'highlightTypes'];

            default:
                // Default to list scope
                return [
                    'category:id,name,slug',
                    'subcategory:id,name,slug',
                    'location:id,name,slug',
                    'user:id,name',
                    'user.profilePicture'
                ];
        }
    }
}
