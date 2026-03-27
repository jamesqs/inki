<?php

namespace App\Modules\Estates\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EstateResource extends JsonResource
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

        // For minimal scope, return only essential fields (IDs only)
        if ($scope === 'minimal') {
            return $this->getMinimalFields();
        }

        // For list scope, return fields needed for property cards
        if ($scope === 'list') {
            return $this->getListFields();
        }

        // Full scope - return everything
        $data = parent::toArray($request);

        // Check if user is authenticated and is the owner
        $user = $request->user();
        $isOwner = $user && $user->id === $this->user_id;

        // Apply address privacy based on display_mode
        if (!$isOwner && isset($data['address_data'])) {
            $data['address_data'] = $this->filterAddressData($data['address_data']);
            $data['address'] = $this->filterAddress($data['address_data']);
            $data['zip'] = $this->filterZip($data['address_data']);
        }

        // Add user/owner information (sanitized for public display)
        if ($this->user) {
            $data['user'] = $this->getUserData($this->user);
        }

        // Add featured fields from highlight types pivot table (new system)
        // Falls back to old estates table columns for backward compatibility
        $targetHighlight = null;
        if ($this->relationLoaded('highlightTypes') && $this->highlightTypes->isNotEmpty()) {
            // Check if a specific type was requested
            $requestedType = $request->query('type');
            if ($requestedType) {
                // Find the specific highlight type
                $targetHighlight = $this->highlightTypes->firstWhere('slug', $requestedType);
            }
            // Fall back to first highlight type if not found or not specified
            if (!$targetHighlight) {
                $targetHighlight = $this->highlightTypes->first();
            }
        }

        if ($targetHighlight && $targetHighlight->pivot) {
            // New system: get data from pivot table
            $data['is_featured'] = true;
            $data['featured_from'] = $targetHighlight->pivot->featured_from;
            $data['featured_until'] = $targetHighlight->pivot->featured_until;
            $data['featured_order'] = $targetHighlight->pivot->featured_order;
            $data['featured_at'] = $targetHighlight->pivot->featured_at;
            $data['highlight_types'] = $this->highlightTypes->map(function ($type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                    'slug' => $type->slug,
                    'featured_from' => $type->pivot->featured_from,
                    'featured_until' => $type->pivot->featured_until,
                    'featured_order' => $type->pivot->featured_order,
                ];
            });
        } else {
            // Old system fallback
            $data['is_featured'] = $this->is_featured;
            $data['featured_from'] = $this->featured_from;
            $data['featured_until'] = $this->featured_until;
            $data['featured_order'] = $this->featured_order;
            $data['featured_at'] = $this->featured_at;
        }

        // Add featured_by user data if relationship is loaded
        if ($this->relationLoaded('featuredBy') && $this->featuredBy) {
            $data['featured_by'] = [
                'id' => $this->featuredBy->id,
                'name' => $this->featuredBy->name,
            ];
        } else {
            $data['featured_by'] = null;
        }

        return $data;
    }

    /**
     * Get sanitized user data for public display
     */
    private function getUserData($user): array
    {
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            // Only show phone if user has enabled it
            'phone' => $user->show_phone ? $user->phone : null,
            // Don't expose email for privacy
            // Password is already hidden by User model
        ];

        // Add profile picture if exists
        if ($user->profilePicture) {
            $userData['profile_picture'] = [
                'url' => $user->profilePicture->url,
                'name' => $user->profilePicture->name,
            ];
        } else {
            $userData['profile_picture'] = null;
        }

        return $userData;
    }

    /**
     * Filter address data based on display_mode
     */
    private function filterAddressData(?array $addressData): ?array
    {
        if (!$addressData) {
            return null;
        }

        $displayMode = $addressData['display_mode'] ?? 'street';

        // Get coordinates with privacy offset for non-exact modes
        $coordinates = null;
        if (isset($addressData['coordinates'])) {
            $lat = $addressData['coordinates']['lat'] ?? null;
            $lng = $addressData['coordinates']['lng'] ?? null;

            if ($lat !== null && $lng !== null) {
                if ($displayMode === 'exact') {
                    // Exact mode: show precise coordinates in [lng, lat] format
                    $coordinates = [(float)$lng, (float)$lat];
                } else {
                    // Other modes: add random offset for privacy (±200m)
                    $coordinates = [
                        (float)$lng + (mt_rand(-200, 200) / 100000),
                        (float)$lat + (mt_rand(-200, 200) / 100000),
                    ];
                }
            }
        }

        switch ($displayMode) {
            case 'exact':
                // Show everything including coordinates and exact address
                $addressData['coordinates'] = $coordinates;
                return $addressData;

            case 'street':
                // Show street but hide house number
                return [
                    'zip' => $addressData['zip'] ?? null,
                    'street' => $addressData['street'] ?? null,
                    'house_number' => null,
                    'plot_number' => null,
                    'display_mode' => $displayMode,
                    'coordinates' => $coordinates,
                ];

            case 'street_only':
                // Show only street name, no zip or numbers
                return [
                    'zip' => null,
                    'street' => $addressData['street'] ?? null,
                    'house_number' => null,
                    'plot_number' => null,
                    'display_mode' => $displayMode,
                    'coordinates' => $coordinates,
                ];

            case 'city_only':
                // Hide everything, location_id relationship will show city
                return [
                    'zip' => null,
                    'street' => null,
                    'house_number' => null,
                    'plot_number' => null,
                    'display_mode' => $displayMode,
                    'coordinates' => $coordinates,
                ];

            default:
                return [
                    'zip' => $addressData['zip'] ?? null,
                    'street' => $addressData['street'] ?? null,
                    'house_number' => null,
                    'plot_number' => null,
                    'display_mode' => $displayMode,
                    'coordinates' => $coordinates,
                ];
        }
    }

    /**
     * Filter legacy address field
     */
    private function filterAddress(?array $addressData): ?string
    {
        if (!$addressData) {
            return null;
        }

        $displayMode = $addressData['display_mode'] ?? 'street';

        switch ($displayMode) {
            case 'exact':
                return $addressData['street'] ?? null;
            case 'street':
            case 'street_only':
                return $addressData['street'] ?? null;
            case 'city_only':
                return null;
            default:
                return $addressData['street'] ?? null;
        }
    }

    /**
     * Filter legacy zip field
     */
    private function filterZip(?array $addressData): ?string
    {
        if (!$addressData) {
            return null;
        }

        $displayMode = $addressData['display_mode'] ?? 'street';

        switch ($displayMode) {
            case 'exact':
            case 'street':
                return $addressData['zip'] ?? null;
            case 'street_only':
            case 'city_only':
                return null;
            default:
                return $addressData['zip'] ?? null;
        }
    }

    /**
     * Get minimal fields for list views to reduce payload size
     * Used when scope=minimal parameter is passed
     *
     * @return array
     */
    /**
     * Get fields needed for property cards in list views
     * Optimized payload for search results and featured properties
     */
    private function getListFields(): array
    {
        $photos = $this->photos ?? [];

        // Limit photos to first 10 for carousel (reduce payload while keeping carousel functional)
        $limitedPhotos = array_slice($photos, 0, 10);

        // Only include display-relevant custom_attributes
        $displayAttrs = $this->getDisplayAttributes();

        // Get minimal address data for display
        $addressData = $this->address_data ?? [];
        $displayMode = $addressData['display_mode'] ?? 'street';

        // Include coordinates for map/heatmap functionality
        // Format: [lng, lat] for GeoJSON compatibility
        // Only include actual coordinates if display_mode allows it, otherwise use approximate location
        $coordinates = null;
        if (isset($addressData['coordinates'])) {
            $lat = $addressData['coordinates']['lat'] ?? null;
            $lng = $addressData['coordinates']['lng'] ?? null;

            if ($lat !== null && $lng !== null) {
                if ($displayMode === 'exact') {
                    // Exact mode: show precise coordinates
                    $coordinates = [(float)$lng, (float)$lat];
                } else {
                    // Other modes: add small random offset for privacy (±0.002 degrees ≈ ±200m)
                    $coordinates = [
                        (float)$lng + (mt_rand(-200, 200) / 100000),
                        (float)$lat + (mt_rand(-200, 200) / 100000),
                    ];
                }
            }
        }

        $minimalAddressData = [
            'display_mode' => $displayMode,
            'street' => $addressData['street'] ?? null,
            'house_number' => $displayMode === 'exact' ? ($addressData['house_number'] ?? null) : null,
            'coordinates' => $coordinates,
        ];

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'price' => $this->price,
            'formatted_price' => $this->formatted_price,
            'currency' => $this->currency,
            'listing_type' => $this->listing_type,
            'is_new_building' => $this->is_new_building,
            'sold' => $this->sold ?? false,
            // Photos for carousel (limited to 10)
            'photos' => $limitedPhotos,
            // Only display-relevant custom attributes
            'custom_attributes' => $displayAttrs,
            // Minimal address data for display
            'address_data' => $minimalAddressData,
            // Minimal user data for profile picture
            'user' => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'profile_picture' => $this->user->profilePicture ? [
                    'url' => $this->user->profilePicture->url,
                ] : null,
            ] : null,
            // Relations (only if eager loaded)
            'category' => $this->whenLoaded('category', fn() => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ]),
            'subcategory' => $this->whenLoaded('subcategory', fn() => [
                'id' => $this->subcategory->id,
                'name' => $this->subcategory->name,
                'slug' => $this->subcategory->slug,
            ]),
            'location' => $this->whenLoaded('location', fn() => [
                'id' => $this->location->id,
                'name' => $this->location->name,
                'slug' => $this->location->slug,
            ]),
        ];
    }

    /**
     * Get only the custom attributes needed for property card display
     */
    private function getDisplayAttributes(): array
    {
        $attrs = $this->custom_attributes ?? [];

        // Only include attributes used by PropertyCard
        $displayKeys = [
            'alapterulet',              // Area (m²)
            'egesz-szobak-szama',       // Whole rooms
            'fel-szobak-szama',         // Half rooms
            'szobak-szama',             // Total rooms (fallback)
            'telek-alapterulete',       // Plot size (houses)
            'emelet',                   // Floor (apartments)
            'kozmu',                    // Utilities (land)
            'garazs-meret',             // Garage size
        ];

        return array_intersect_key($attrs, array_flip($displayKeys));
    }

    private function getMinimalFields(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'price' => $this->price,
            'listing_type' => $this->listing_type,
            'category_id' => $this->category_id,
            'subcategory_id' => $this->subcategory_id,
            'location_id' => $this->location_id,
            'thumbnail_url' => $this->thumbnail_url ?? $this->photos[0] ?? null,
            // Include relations only if they were eager loaded
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'slug' => $this->category->slug,
                ];
            }),
            'subcategory' => $this->whenLoaded('subcategory', function () {
                return [
                    'id' => $this->subcategory->id,
                    'name' => $this->subcategory->name,
                    'slug' => $this->subcategory->slug,
                ];
            }),
            'location' => $this->whenLoaded('location', function () {
                return [
                    'id' => $this->location->id,
                    'name' => $this->location->name,
                    'slug' => $this->location->slug,
                ];
            }),
        ];
    }
}
