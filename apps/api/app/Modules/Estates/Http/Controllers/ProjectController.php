<?php

namespace App\Modules\Estates\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Estates\Models\Project;
use App\Modules\Estates\Models\ProjectImage;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /**
     * Get all projects (Admin)
     */
    public function index(Request $request)
    {
        $query = Project::query()->with(['creator', 'images']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $projects = $query->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));

        return response()->json($projects);
    }

    /**
     * Get single project
     */
    public function show($id)
    {
        $project = Project::with(['creator', 'images', 'estates.category', 'estates.location'])
            ->findOrFail($id);

        return response()->json($project);
    }

    /**
     * Create new project (Admin)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,draft',
            'cover_image' => 'nullable|image|max:5120',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['created_by'] = auth()->id();

        // Handle cover image upload with WebP conversion
        if ($request->hasFile('cover_image')) {
            $result = ImageService::storeAsWebP(
                $request->file('cover_image'),
                'projects/covers',
                'public'
            );
            $validated['cover_image_path'] = $result['path'];
        }

        $project = Project::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Projekt sikeresen létrehozva',
            'data' => $project->load(['creator', 'images']),
        ], 201);
    }

    /**
     * Update project (Admin)
     */
    public function update(Request $request, Project $project): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'status' => 'sometimes|required|in:active,inactive,draft',
            'cover_image' => 'nullable|image|max:5120',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Handle cover image upload with WebP conversion
        if ($request->hasFile('cover_image')) {
            // Delete old image
            if ($project->cover_image_path) {
                Storage::disk('public')->delete($project->cover_image_path);
            }

            $result = ImageService::storeAsWebP(
                $request->file('cover_image'),
                'projects/covers',
                'public'
            );
            $validated['cover_image_path'] = $result['path'];
        }

        $project->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Projekt sikeresen frissítve',
            'data' => $project->fresh(['creator', 'images']),
        ]);
    }

    /**
     * Delete project (Admin)
     */
    public function destroy(Project $project): JsonResponse
    {
        // Delete cover image
        if ($project->cover_image_path) {
            Storage::disk('public')->delete($project->cover_image_path);
        }

        // Delete gallery images
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Projekt sikeresen törölve',
        ]);
    }

    /**
     * Add image to project gallery (Admin)
     */
    public function addImage(Request $request, Project $project): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|max:5120',
            'order' => 'nullable|integer|min:0',
        ]);

        $result = ImageService::storeAsWebP(
            $request->file('image'),
            'projects/gallery',
            'public'
        );

        $image = $project->images()->create([
            'image_path' => $result['path'],
            'order' => $request->input('order', 0),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kép sikeresen hozzáadva',
            'data' => $image,
        ], 201);
    }

    /**
     * Delete image from project gallery (Admin)
     */
    public function deleteImage(Project $project, ProjectImage $image): JsonResponse
    {
        if ($image->project_id !== $project->id) {
            return response()->json([
                'success' => false,
                'message' => 'Ez a kép nem tartozik ehhez a projekthez',
            ], 403);
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kép sikeresen törölve',
        ]);
    }

    /**
     * Reorder project images (Admin)
     */
    public function reorderImages(Request $request, Project $project): JsonResponse
    {
        $request->validate([
            'orders' => 'required|array',
            'orders.*.id' => 'required|exists:project_images,id',
            'orders.*.order' => 'required|integer|min:0',
        ]);

        foreach ($request->orders as $item) {
            ProjectImage::where('id', $item['id'])
                ->where('project_id', $project->id)
                ->update(['order' => $item['order']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Képek sorrendje frissítve',
        ]);
    }

    /**
     * Add estate to project (Admin)
     */
    public function addEstate(Request $request, Project $project): JsonResponse
    {
        $validated = $request->validate([
            'estate_id' => 'required|exists:estates,id',
            'phase' => 'nullable|string|max:255',
            'building' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
        ]);

        // Check if already exists
        if ($project->estates()->where('estate_id', $validated['estate_id'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Ez az ingatlan már hozzá van adva a projekthez',
            ], 422);
        }

        $project->estates()->attach($validated['estate_id'], [
            'phase' => $validated['phase'] ?? null,
            'building' => $validated['building'] ?? null,
            'floor' => $validated['floor'] ?? null,
            'order' => $validated['order'] ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ingatlan sikeresen hozzáadva a projekthez',
            'data' => $project->fresh(['estates']),
        ]);
    }

    /**
     * Remove estate from project (Admin)
     */
    public function removeEstate(Project $project, $estateId): JsonResponse
    {
        $project->estates()->detach($estateId);

        return response()->json([
            'success' => true,
            'message' => 'Ingatlan eltávolítva a projektből',
        ]);
    }

    /**
     * Update estate in project (Admin)
     */
    public function updateEstate(Request $request, Project $project, $estateId): JsonResponse
    {
        $validated = $request->validate([
            'phase' => 'nullable|string|max:255',
            'building' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
        ]);

        DB::table('project_estates')
            ->where('project_id', $project->id)
            ->where('estate_id', $estateId)
            ->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Ingatlan adatai frissítve',
        ]);
    }

    /**
     * Get estates grouped by category (phase, building, floor)
     */
    public function getEstatesGrouped(Request $request, Project $project): JsonResponse
    {
        $groupBy = $request->input('group_by', 'phase'); // phase, building, floor

        $method = match($groupBy) {
            'building' => 'estatesByBuilding',
            'floor' => 'estatesByFloor',
            default => 'estatesByPhase',
        };

        $grouped = $project->$method();

        return response()->json([
            'success' => true,
            'data' => $grouped,
        ]);
    }

    /**
     * Get public active projects
     */
    public function publicIndex(Request $request)
    {
        $projects = Project::active()
            ->with(['images'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 12));

        return response()->json($projects);
    }

    /**
     * Get public project by slug
     */
    public function publicShow($slug)
    {
        $project = Project::where('slug', $slug)
            ->where('status', 'active')
            ->with(['images', 'estates' => function($query) {
                $query->where('status', 'approved');
            }, 'estates.category', 'estates.location'])
            ->firstOrFail();

        return response()->json($project);
    }
}
