<?php

namespace App\Modules\Locations\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Locations\Models\Location;
use App\Modules\Locations\Http\Requests\LocationRequest;
use App\Modules\Locations\Http\Resources\LocationResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     * Cached for 24 hours since locations rarely change.
     */
    public function index(): AnonymousResourceCollection|JsonResponse
    {
        $scope = request('scope', 'full');
        $isRaw = request()->has('raw');
        $name = request('name');

        // For raw requests without name filter, use cache
        if ($isRaw && !$name) {
            $cacheKey = "locations_all_{$scope}";
            $cacheTTL = 60 * 60 * 24; // 24 hours

            $locations = Cache::remember($cacheKey, $cacheTTL, function () {
                return Location::all();
            });

            return LocationResource::collection($locations)
                ->response()
                ->header('Cache-Control', 'public, max-age=86400') // 24 hours browser cache
                ->header('X-Cache-Status', 'from-cache');
        }

        // Non-cached queries (with filters or pagination)
        $query = Location::query();

        if ($name) {
            $query->where('name', 'like', "%{$name}%");
        }

        if ($isRaw) {
            return LocationResource::collection($query->get());
        }

        return LocationResource::collection($query->paginate());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LocationRequest $request): LocationResource
    {
        $validated = $request->validated();

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $location = Location::create($validated);

        // Clear location cache
        $this->clearLocationCache();

        return new LocationResource($location);
    }

    /**
     * Display the specified resource.
     */
    public function show(Location $Location): LocationResource
    {
        return new LocationResource($Location);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LocationRequest $request, Location $location): LocationResource
    {
        $validated = $request->validated();

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $location->update($validated);

        // Clear location cache
        $this->clearLocationCache();

        return new LocationResource($location);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Location $Location): Response
    {
        $Location->delete();

        // Clear location cache
        $this->clearLocationCache();

        return response()->noContent();
    }

    /**
     * Clear all location cache keys.
     */
    private function clearLocationCache(): void
    {
        Cache::forget('locations_all_full');
        Cache::forget('locations_all_minimal');
        Cache::forget('locations_all_list');
    }

    /**
     * Search locations by name with autocomplete functionality.
     *
     * @return JsonResponse
     */
    public function search(): JsonResponse
    {
        // Validate request parameters
        $validator = Validator::make(request()->all(), [
            'q' => 'required|string|min:2|max:255',
            'limit' => 'nullable|integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $query = request('q');
        $limit = request('limit', 50);

        // Build the search query with relevance ordering
        $locations = Location::query()
            // Case-insensitive search using LOWER
            ->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($query) . '%'])
            // Order by importance first (higher importance = more relevant)
            ->orderByRaw('importance DESC')
            // Order by relevance: exact match first, then starts-with, then contains
            ->orderByRaw("
                CASE
                    WHEN LOWER(name) = ? THEN 1
                    WHEN LOWER(name) LIKE ? THEN 2
                    ELSE 3
                END
            ", [
                strtolower($query),
                strtolower($query) . '%'
            ])
            // Finally order by name for consistency
            ->orderBy('name', 'asc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => LocationResource::collection($locations)
        ]);
    }

    /**
     * Search location by zip code.
     *
     * @return JsonResponse
     */
    public function searchByZip(): JsonResponse
    {
        // Validate request parameters
        $validator = Validator::make(request()->all(), [
            'zip' => 'required|string|size:4|regex:/^\d{4}$/',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $zipCode = request('zip');

        // Find all locations by zip code using the ZipCode model
        $locations = \App\Modules\Locations\Models\ZipCode::findAllLocationsByZipCode($zipCode);

        if ($locations->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Location not found for the given zip code',
                'data' => null
            ], 404);
        }

        // If only one location, return it directly (backwards compatible)
        if ($locations->count() === 1) {
            return response()->json([
                'success' => true,
                'data' => new LocationResource($locations->first()),
                'multiple' => false
            ]);
        }

        // If multiple locations, return all of them
        return response()->json([
            'success' => true,
            'data' => LocationResource::collection($locations),
            'multiple' => true
        ]);
    }
}
