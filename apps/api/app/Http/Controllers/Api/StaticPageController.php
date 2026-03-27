<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StaticPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    /**
     * List all static pages (admin)
     */
    public function index(): JsonResponse
    {
        $pages = StaticPage::select('id', 'slug', 'title', 'meta_title', 'effective_date', 'updated_at')
            ->orderBy('title')
            ->get();

        return response()->json($pages);
    }

    /**
     * Get a static page by slug (public)
     */
    public function show(string $slug): JsonResponse
    {
        $page = StaticPage::where('slug', $slug)->first();

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        return response()->json($page);
    }

    /**
     * Update a static page (admin)
     */
    public function update(Request $request, string $slug): JsonResponse
    {
        $page = StaticPage::where('slug', $slug)->first();

        if (!$page) {
            // Create if doesn't exist
            $page = new StaticPage();
            $page->slug = $slug;
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'effective_date' => 'nullable|date',
        ]);

        $page->fill($validated);
        $page->save();

        return response()->json($page);
    }
}
