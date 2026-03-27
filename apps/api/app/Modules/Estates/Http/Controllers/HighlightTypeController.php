<?php

namespace App\Modules\Estates\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Estates\Models\HighlightType;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HighlightTypeController extends Controller
{
    /**
     * Get all highlight types
     */
    public function index(): JsonResponse
    {
        $types = HighlightType::all();

        return response()->json([
            'success' => true,
            'data' => $types,
        ]);
    }

    /**
     * Get single highlight type with estates
     */
    public function show($id): JsonResponse
    {
        $type = HighlightType::with(['activeEstates.category', 'activeEstates.location'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $type,
        ]);
    }

    /**
     * Get highlight type by slug
     */
    public function getBySlug($slug): JsonResponse
    {
        $type = HighlightType::where('slug', $slug)
            ->with(['activeEstates.category', 'activeEstates.location'])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $type,
        ]);
    }

    /**
     * Get statistics for all highlight types (Admin)
     */
    public function statistics(): JsonResponse
    {
        $types = HighlightType::withCount([
            'estates',
            'estates as active_estates_count' => function ($query) {
                $query->where('estates.status', 'approved')
                    ->where(function ($q) {
                        $q->whereNull('estate_highlights.featured_until')
                            ->orWhere('estate_highlights.featured_until', '>', now());
                    })
                    ->where(function ($q) {
                        $q->whereNull('estate_highlights.featured_from')
                            ->orWhere('estate_highlights.featured_from', '<=', now());
                    });
            }
        ])->get();

        return response()->json([
            'success' => true,
            'data' => $types,
        ]);
    }
}
