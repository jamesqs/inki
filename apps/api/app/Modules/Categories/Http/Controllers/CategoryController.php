<?php

namespace App\Modules\Categories\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Attributes\Models\Attribute;
use App\Modules\Categories\Models\Category;
use App\Modules\Categories\Http\Requests\CategoryRequest;
use App\Modules\Categories\Http\Requests\CategoryAttributeRequest;
use App\Modules\Categories\Http\Resources\CategoryResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     * Cached for 24 hours since categories rarely change.
     */
    public function index(): AnonymousResourceCollection|JsonResponse
    {
        $scope = request('scope', 'full');
        $isRaw = request()->has('raw');
        $name = request('name');

        // For raw requests without name filter, use cache
        if ($isRaw && !$name) {
            $cacheKey = "categories_all_{$scope}";
            $cacheTTL = 60 * 60 * 24; // 24 hours

            $categories = Cache::remember($cacheKey, $cacheTTL, function () {
                return Category::all();
            });

            return CategoryResource::collection($categories)
                ->response()
                ->header('Cache-Control', 'public, max-age=86400')
                ->header('X-Cache-Status', 'from-cache');
        }

        // Non-cached queries (with filters or pagination)
        $query = Category::query();

        if ($name) {
            $query->where('name', 'like', "%{$name}%");
        }

        if ($isRaw) {
            return CategoryResource::collection($query->get());
        }

        return CategoryResource::collection($query->paginate());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request): CategoryResource
    {
        $validated = $request->validated();

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category = Category::create($validated);

        $this->clearCategoryCache();

        return new CategoryResource($category);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $Category): CategoryResource
    {
        return new CategoryResource($Category);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category): CategoryResource
    {
        $validated = $request->validated();

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category->update($validated);

        $this->clearCategoryCache();

        return new CategoryResource($category);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $Category): Response
    {
        $Category->delete();

        $this->clearCategoryCache();

        return response()->noContent();
    }

    /**
     * Clear all category cache keys.
     */
    private function clearCategoryCache(): void
    {
        Cache::forget('categories_all_full');
        Cache::forget('categories_all_minimal');
        Cache::forget('categories_all_list');
    }

    /**
     * Get attributes attached to a category
     */
    public function getAttributes(Category $category): JsonResponse
    {
        $attributes = $category->attributes()->get();

        // Collect all conditional field IDs
        $conditionalFieldIds = collect();
        foreach ($attributes as $attribute) {
            if ($attribute->conditional_fields_true) {
                $conditionalFieldIds = $conditionalFieldIds->merge($attribute->conditional_fields_true);
            }
            if ($attribute->conditional_fields_false) {
                $conditionalFieldIds = $conditionalFieldIds->merge($attribute->conditional_fields_false);
            }
            if ($attribute->conditional_fields_map) {
                foreach ($attribute->conditional_fields_map as $fields) {
                    if (is_array($fields)) {
                        $conditionalFieldIds = $conditionalFieldIds->merge($fields);
                    }
                }
            }
        }

        // Get unique conditional field IDs that are NOT already in the main attributes
        $mainAttributeIds = $attributes->pluck('id');
        $conditionalFieldIds = $conditionalFieldIds->unique()->diff($mainAttributeIds);

        // Fetch the conditional field attributes
        $conditionalAttributes = Attribute::whereIn('id', $conditionalFieldIds)->get();

        // Merge main attributes with conditional attributes
        $allAttributes = $attributes->concat($conditionalAttributes);

        return response()->json([
            'data' => $allAttributes->map(function ($attribute) {
                $response = [
                    'id' => $attribute->id,
                    'name' => $attribute->name,
                    'slug' => $attribute->slug,
                    'display_name' => $attribute->display_name,
                    'type' => $attribute->type,
                    'options' => $attribute->options,
                    'is_required' => $attribute->is_required,
                    'is_searchable' => $attribute->is_searchable,
                    'conditional_fields_true' => $attribute->conditional_fields_true,
                    'conditional_fields_false' => $attribute->conditional_fields_false,
                    'conditional_fields_map' => $attribute->conditional_fields_map,
                ];

                // Add pivot data only if it exists (main attributes have pivot)
                if (isset($attribute->pivot)) {
                    $response['pivot'] = [
                        'required' => $attribute->pivot->required,
                        'order' => $attribute->pivot->order,
                        'group' => $attribute->pivot->group,
                        'created_at' => $attribute->pivot->created_at,
                        'updated_at' => $attribute->pivot->updated_at,
                    ];
                } else {
                    // Conditional fields don't have pivot, set defaults
                    $response['pivot'] = [
                        'required' => false,
                        'order' => 999, // High order to place at end
                        'group' => null,
                        'created_at' => null,
                        'updated_at' => null,
                    ];
                }

                return $response;
            }),
            'group_order' => $category->group_order ?? []
        ]);
    }

    /**
     * Attach attributes to a category
     */
    public function attachAttributes(CategoryAttributeRequest $request, Category $category): JsonResponse
    {
        $validated = $request->validated();

        foreach ($validated['attributes'] as $attributeData) {
            $category->attributes()->attach($attributeData['attribute_id'], [
                'required' => $attributeData['required'] ?? false,
                'order' => $attributeData['order'] ?? 0,
            ]);
        }

        return response()->json(['message' => 'Attributes attached successfully']);
    }

    /**
     * Detach attributes from a category
     */
    public function detachAttributes(Category $category): JsonResponse
    {
        $attributeIds = request('attribute_ids', []);

        if (empty($attributeIds)) {
            $category->attributes()->detach();
        } else {
            $category->attributes()->detach($attributeIds);
        }

        return response()->json(['message' => 'Attributes detached successfully']);
    }

    /**
     * Update attribute pivot data for a category
     */
    public function updateAttributePivot(CategoryAttributeRequest $request, Category $category, Attribute $attribute): JsonResponse
    {
        $validated = $request->validated();
        $attributeData = $validated['attributes'][0];

        $category->attributes()->updateExistingPivot($attribute->id, [
            'required' => $attributeData['required'] ?? false,
            'order' => $attributeData['order'] ?? 0,
        ]);

        return response()->json(['message' => 'Attribute updated successfully']);
    }

    /**
     * Sync attributes with a category (replace all existing attachments)
     */
    public function syncAttributes(CategoryAttributeRequest $request, Category $category): JsonResponse
    {
        $validated = $request->validated();

        $syncData = [];
        foreach ($validated['attributes'] as $attributeData) {
            $syncData[$attributeData['attribute_id']] = [
                'required' => $attributeData['required'] ?? false,
                'order' => $attributeData['order'] ?? 0,
                'group' => $attributeData['group'] ?? null,
            ];
        }

        $category->attributes()->sync($syncData);

        // Save group order if provided
        if (isset($validated['group_order'])) {
            $category->group_order = $validated['group_order'];
            $category->save();
        }

        return response()->json(['message' => 'Attributes synchronized successfully']);
    }
}
