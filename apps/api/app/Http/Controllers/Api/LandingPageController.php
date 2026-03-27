<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LandingPageController extends Controller
{
    /**
     * Get landing page by slug
     */
    public function getBySlug($slug)
    {
        if (!preg_match('/^[a-z0-9\-]+$/', $slug)) {
            return response()->json([
                'success' => false,
                'statusCode' => 404,
                'statusMessage' => 'Landing page not found'
            ], 404);
        }

        $filePath = "landing-pages/{$slug}.json";

        if (!Storage::disk('local')->exists($filePath)) {
            return response()->json([
                'success' => false,
                'statusCode' => 404,
                'statusMessage' => 'Landing page not found'
            ], 404);
        }

        $content = Storage::disk('local')->get($filePath);
        $landingPage = json_decode($content, true);

        // Only show published pages
        if ($landingPage['status'] !== 'published') {
            return response()->json([
                'success' => false,
                'statusCode' => 404,
                'statusMessage' => 'Landing page not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $landingPage
        ]);
    }

    /**
     * List all landing pages (admin only)
     */
    public function index()
    {
        $files = Storage::disk('local')->files('landing-pages');
        $landingPages = [];

        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'json') {
                $content = Storage::disk('local')->get($file);
                $landingPage = json_decode($content, true);
                $landingPages[] = $landingPage;
            }
        }

        // Sort by updated_at desc
        usort($landingPages, function ($a, $b) {
            return strtotime($b['updatedAt']) - strtotime($a['updatedAt']);
        });

        return response()->json([
            'success' => true,
            'data' => $landingPages
        ]);
    }

    /**
     * Get single landing page (admin only)
     */
    public function show($id)
    {
        $files = Storage::disk('local')->files('landing-pages');

        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'json') {
                $content = Storage::disk('local')->get($file);
                $landingPage = json_decode($content, true);

                if ($landingPage['id'] === $id) {
                    return response()->json([
                        'success' => true,
                        'data' => $landingPage
                    ]);
                }
            }
        }

        return response()->json([
            'success' => false,
            'statusCode' => 404,
            'statusMessage' => 'Landing page not found'
        ], 404);
    }

    /**
     * Create new landing page
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'campaignName' => 'required|string',
            'slug' => 'required|string|unique_landing_page_slug',
            'theme' => 'required|array',
            'hero' => 'required|array',
            'ctas' => 'array',
            'sections' => 'array',
            'form' => 'required|array',
            'meta' => 'required|array'
        ]);

        $landingPage = [
            'id' => 'lp_' . Str::random(12),
            'campaignName' => $validated['campaignName'],
            'slug' => $validated['slug'],
            'status' => 'draft',
            'theme' => $validated['theme'],
            'hero' => $validated['hero'],
            'ctas' => $validated['ctas'] ?? [],
            'sections' => $validated['sections'] ?? [],
            'form' => $validated['form'],
            'meta' => $validated['meta'],
            'createdAt' => now()->toISOString(),
            'updatedAt' => now()->toISOString(),
            'publishedAt' => null
        ];

        $filePath = "landing-pages/{$validated['slug']}.json";
        Storage::disk('local')->put($filePath, json_encode($landingPage, JSON_PRETTY_PRINT));

        return response()->json([
            'success' => true,
            'data' => $landingPage
        ], 201);
    }

    /**
     * Update landing page
     */
    public function update(Request $request, $id)
    {
        $files = Storage::disk('local')->files('landing-pages');
        $found = false;
        $oldSlug = null;

        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'json') {
                $content = Storage::disk('local')->get($file);
                $landingPage = json_decode($content, true);

                if ($landingPage['id'] === $id) {
                    $found = true;
                    $oldSlug = $landingPage['slug'];

                    // Update fields
                    $landingPage = array_merge($landingPage, $request->only([
                        'campaignName', 'slug', 'status', 'theme', 'hero',
                        'ctas', 'sections', 'form', 'meta'
                    ]));
                    $landingPage['updatedAt'] = now()->toISOString();

                    if ($request->status === 'published' && !$landingPage['publishedAt']) {
                        $landingPage['publishedAt'] = now()->toISOString();
                    }

                    // If slug changed, rename file
                    $newSlug = $landingPage['slug'];
                    if ($oldSlug !== $newSlug) {
                        Storage::disk('local')->delete("landing-pages/{$oldSlug}.json");
                    }

                    $filePath = "landing-pages/{$newSlug}.json";
                    Storage::disk('local')->put($filePath, json_encode($landingPage, JSON_PRETTY_PRINT));

                    return response()->json([
                        'success' => true,
                        'data' => $landingPage
                    ]);
                }
            }
        }

        return response()->json([
            'success' => false,
            'statusCode' => 404,
            'statusMessage' => 'Landing page not found'
        ], 404);
    }

    /**
     * Delete landing page
     */
    public function destroy($id)
    {
        $files = Storage::disk('local')->files('landing-pages');

        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'json') {
                $content = Storage::disk('local')->get($file);
                $landingPage = json_decode($content, true);

                if ($landingPage['id'] === $id) {
                    Storage::disk('local')->delete($file);

                    return response()->json([
                        'success' => true,
                        'message' => 'Landing page deleted successfully'
                    ]);
                }
            }
        }

        return response()->json([
            'success' => false,
            'statusCode' => 404,
            'statusMessage' => 'Landing page not found'
        ], 404);
    }

    /**
     * Submit landing page form
     */
    public function submitForm(Request $request, $slug)
    {
        if (!preg_match('/^[a-z0-9\-]+$/', $slug)) {
            return response()->json([
                'success' => false,
                'statusCode' => 404,
                'statusMessage' => 'Landing page not found'
            ], 404);
        }

        $validated = $request->validate([
            'landingPageId' => 'required|string|max:50',
            'formData' => 'required|array|max:50',
            'metadata' => 'array|max:10'
        ]);

        // Store form submission
        $submission = [
            'id' => 'sub_' . Str::random(12),
            'landingPageId' => $validated['landingPageId'],
            'slug' => $slug,
            'formData' => $validated['formData'],
            'metadata' => $validated['metadata'] ?? [],
            'submittedAt' => now()->toISOString()
        ];

        $submissionsPath = "landing-pages/submissions/{$slug}";
        if (!Storage::disk('local')->exists($submissionsPath)) {
            Storage::disk('local')->makeDirectory($submissionsPath);
        }

        $fileName = "{$submissionsPath}/{$submission['id']}.json";
        Storage::disk('local')->put($fileName, json_encode($submission, JSON_PRETTY_PRINT));

        return response()->json([
            'success' => true,
            'message' => 'Form submitted successfully',
            'data' => $submission
        ], 201);
    }
}
