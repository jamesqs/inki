<?php

namespace App\Modules\Attributes\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'slug' => $this->slug,
            'unit' => $this->unit,
            'options' => $this->options,
            'is_required' => $this->is_required,
            'is_searchable' => $this->is_searchable,
            'conditional_fields_true' => $this->conditional_fields_true,
            'conditional_fields_false' => $this->conditional_fields_false,
            'conditional_fields_map' => $this->conditional_fields_map,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
