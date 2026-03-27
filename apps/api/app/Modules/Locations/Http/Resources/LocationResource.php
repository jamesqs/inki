<?php

namespace App\Modules\Locations\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LocationResource extends JsonResource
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
                'name' => $this->name,
                'slug' => $this->slug,
            ];
        }

        // Full scope: all fields
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'importance' => $this->importance,
            'county_id' => $this->county_id,
            'type' => $this->type,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
