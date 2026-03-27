<?php

namespace App\Modules\Locations\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Locations\Models\District;
use App\Modules\Locations\Http\Requests\DistrictRequest;
use App\Modules\Locations\Http\Resources\DistrictResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class DistrictController extends Controller
{
    /**
     * Display a listing of districts.
     */
    public function index(): AnonymousResourceCollection|JsonResponse
    {
        $isRaw = request()->has('raw');
        $locationId = request('location_id');
        $name = request('name');

        $query = District::with('location');

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        if ($name) {
            $query->where('name', 'like', "%{$name}%");
        }

        $query->orderBy('importance', 'desc')->orderBy('name', 'asc');

        if ($isRaw) {
            return DistrictResource::collection($query->get());
        }

        return DistrictResource::collection($query->paginate(25));
    }

    /**
     * Store a newly created district.
     */
    public function store(DistrictRequest $request): DistrictResource
    {
        $validated = $request->validated();

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $district = District::create($validated);
        $district->load('location');

        $this->clearCache();

        return new DistrictResource($district);
    }

    /**
     * Display the specified district.
     */
    public function show(District $district): DistrictResource
    {
        $district->load('location');
        return new DistrictResource($district);
    }

    /**
     * Update the specified district.
     */
    public function update(DistrictRequest $request, District $district): DistrictResource
    {
        $validated = $request->validated();

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $district->update($validated);
        $district->load('location');

        $this->clearCache();

        return new DistrictResource($district);
    }

    /**
     * Remove the specified district.
     */
    public function destroy(District $district): Response
    {
        $district->delete();

        $this->clearCache();

        return response()->noContent();
    }

    /**
     * Search districts by name.
     */
    public function search(): JsonResponse
    {
        $query = request('q');
        $locationId = request('location_id');
        $limit = request('limit', 50);

        if (!$query || strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Search query must be at least 2 characters',
            ], 422);
        }

        $districts = District::with('location')
            ->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($query) . '%'])
            ->when($locationId, fn ($q) => $q->where('location_id', $locationId))
            ->orderByRaw('importance DESC')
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
            ->orderBy('name', 'asc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => DistrictResource::collection($districts),
        ]);
    }

    private function clearCache(): void
    {
        Cache::forget('districts_all');
    }
}
