<?php

namespace App\Modules\Categories\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubcategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        $scope = $request->query('scope', 'full');

        // Minimal scope: only essential fields for dropdowns/filters
        if ($scope === 'minimal' || $scope === 'list') {
            return [
                'id' => $this->id,
                'category_id' => $this->category_id,
                'name' => $this->name,
                'slug' => $this->slug,
            ];
        }

        // Full scope: all fields
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category' => $this->when(
                $this->relationLoaded('category'),
                function () {
                    return [
                        'id' => $this->category->id,
                        'name' => $this->category->name,
                        'slug' => $this->category->slug,
                    ];
                }
            ),
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'attributes' => $this->when(
                $this->relationLoaded('attributes'),
                $this->attributes->map(function ($attribute) {
                    return [
                        'id' => $attribute->id,
                        'name' => $attribute->name,
                        'slug' => $attribute->slug,
                        'type' => $attribute->type,
                        'options' => $attribute->options,
                        'required' => $attribute->pivot->required,
                        'order' => $attribute->pivot->order,
                        'group' => $attribute->pivot->group,
                    ];
                })
            ),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
