<?php

namespace App\Modules\Categories\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Attributes\Models\Attribute;
use App\Modules\Categories\Models\Subcategory;
use App\Modules\Categories\Http\Requests\SubcategoryRequest;
use App\Modules\Categories\Http\Requests\SubcategoryAttributeRequest;
use App\Modules\Categories\Http\Resources\SubcategoryResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;

class SubcategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $query = Subcategory::query()->with('category');

        // Filter by category_id if provided
        if ($categoryId = request('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // If you need to search by specific fields
        if ($name = request('name')) {
            $query->where('name', 'like', "%{$name}%");
        }

        // if the get parameter raw is present, return all subcategories without pagination
        if (request()->has('raw')) {
            $subcategories = $query->get();
            return SubcategoryResource::collection($subcategories);
        }

        $subcategories = $query->paginate();
        return SubcategoryResource::collection($subcategories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SubcategoryRequest $request): SubcategoryResource
    {
        $validated = $request->validated();

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $subcategory = Subcategory::create($validated);
        return new SubcategoryResource($subcategory->load('category'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Subcategory $subcategory): SubcategoryResource
    {
        return new SubcategoryResource($subcategory->load('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SubcategoryRequest $request, Subcategory $subcategory): SubcategoryResource
    {
        $validated = $request->validated();

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $subcategory->update($validated);
        return new SubcategoryResource($subcategory->load('category'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subcategory $subcategory): Response
    {
        $subcategory->delete();
        return response()->noContent();
    }

    /**
     * Get all subcategories for a specific category
     */
    public function getByCategoryId($categoryId): AnonymousResourceCollection
    {
        $subcategories = Subcategory::where('category_id', $categoryId)
            ->with('category')
            ->get();

        return SubcategoryResource::collection($subcategories);
    }

    /**
     * Get attributes attached to a subcategory
     */
    public function getAttributes(Subcategory $subcategory): JsonResponse
    {
        $attributes = $subcategory->attributes()->get();

        // Recursively collect ALL conditional field IDs (full transitive closure)
        $allAttributes = $attributes;
        $processedIds = $attributes->pluck('id')->flip()->all(); // id => true map
        $toProcess = $attributes->all();

        while (!empty($toProcess)) {
            $newIds = collect();
            foreach ($toProcess as $attribute) {
                if ($attribute->conditional_fields_true) {
                    $newIds = $newIds->merge($attribute->conditional_fields_true);
                }
                if ($attribute->conditional_fields_false) {
                    $newIds = $newIds->merge($attribute->conditional_fields_false);
                }
                if ($attribute->conditional_fields_map) {
                    foreach ($attribute->conditional_fields_map as $fields) {
                        if (is_array($fields)) {
                            $newIds = $newIds->merge($fields);
                        }
                    }
                }
            }

            $newIds = $newIds->unique()->filter(fn($id) => !isset($processedIds[$id]))->values();

            if ($newIds->isEmpty()) {
                break;
            }

            $newAttributes = Attribute::whereIn('id', $newIds)->get();
            foreach ($newIds as $id) {
                $processedIds[$id] = true;
            }
            $allAttributes = $allAttributes->concat($newAttributes);
            $toProcess = $newAttributes->all();
        }

        return response()->json([
            'data' => $allAttributes->map(function ($attribute) {
                $response = [
                    'id' => $attribute->id,
                    'name' => $attribute->name,
                    'slug' => $attribute->slug,
                    'display_name' => $attribute->display_name,
                    'type' => $attribute->type,
                    'unit' => $attribute->unit,
                    'options' => $attribute->options,
                    'is_required' => $attribute->is_required,
                    'is_searchable' => $attribute->is_searchable,
                    'conditional_fields_true' => $attribute->conditional_fields_true,
                    'conditional_fields_false' => $attribute->conditional_fields_false,
                    'conditional_fields_map' => $attribute->conditional_fields_map,
                ];

                // Add pivot data only if it exists (main attributes have pivot)
                $response['is_conditional'] = !isset($attribute->pivot);
                if (isset($attribute->pivot)) {
                    $response['pivot'] = [
                        'required' => $attribute->pivot->required,
                        'order' => $attribute->pivot->order,
                        'group' => $attribute->pivot->group,
                        'listing_type' => $attribute->pivot->listing_type,
                        'created_at' => $attribute->pivot->created_at,
                        'updated_at' => $attribute->pivot->updated_at,
                    ];
                } else {
                    // Conditional fields don't have pivot, set defaults
                    $response['pivot'] = [
                        'required' => false,
                        'order' => 999,
                        'group' => null,
                        'listing_type' => null,
                        'created_at' => null,
                        'updated_at' => null,
                    ];
                }

                return $response;
            })
        ]);
    }

    /**
     * Attach attributes to a subcategory
     */
    public function attachAttributes(SubcategoryAttributeRequest $request, Subcategory $subcategory): JsonResponse
    {
        $validated = $request->validated();

        foreach ($validated['attributes'] as $attributeData) {
            $subcategory->attributes()->attach($attributeData['attribute_id'], [
                'required' => $attributeData['required'] ?? false,
                'order' => $attributeData['order'] ?? 0,
                'group' => $attributeData['group'] ?? null,
                'listing_type' => $attributeData['listing_type'] ?? null,
            ]);
        }

        return response()->json(['message' => 'Attributes attached successfully']);
    }

    /**
     * Detach attributes from a subcategory
     */
    public function detachAttributes(Subcategory $subcategory): JsonResponse
    {
        $attributeIds = request('attribute_ids', []);

        if (empty($attributeIds)) {
            $subcategory->attributes()->detach();
        } else {
            $subcategory->attributes()->detach($attributeIds);
        }

        return response()->json(['message' => 'Attributes detached successfully']);
    }

    /**
     * Update attribute pivot data for a subcategory
     */
    public function updateAttributePivot(SubcategoryAttributeRequest $request, Subcategory $subcategory, Attribute $attribute): JsonResponse
    {
        $validated = $request->validated();
        $attributeData = $validated['attributes'][0];

        $subcategory->attributes()->updateExistingPivot($attribute->id, [
            'required' => $attributeData['required'] ?? false,
            'order' => $attributeData['order'] ?? 0,
            'group' => $attributeData['group'] ?? null,
            'listing_type' => $attributeData['listing_type'] ?? null,
        ]);

        return response()->json(['message' => 'Attribute updated successfully']);
    }

    /**
     * Sync attributes with a subcategory (replace all existing attachments)
     */
    public function syncAttributes(SubcategoryAttributeRequest $request, Subcategory $subcategory): JsonResponse
    {
        $validated = $request->validated();

        $syncData = [];
        foreach ($validated['attributes'] as $attributeData) {
            $syncData[$attributeData['attribute_id']] = [
                'required' => $attributeData['required'] ?? false,
                'order' => $attributeData['order'] ?? 0,
                'group' => $attributeData['group'] ?? null,
                'listing_type' => $attributeData['listing_type'] ?? null,
            ];
        }

        $subcategory->attributes()->sync($syncData);

        return response()->json(['message' => 'Attributes synchronized successfully']);
    }
}
