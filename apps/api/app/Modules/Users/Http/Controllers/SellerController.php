<?php

namespace App\Modules\Users\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Estates\Models\Estate;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SellerController extends Controller
{
    /**
     * Display the specified seller/user profile with their active property listings.
     *
     * @param Request $request
     * @param int $id The user/seller ID
     * @return JsonResponse
     */
    public function show(Request $request, int $id): JsonResponse
    {
        try {
            // Find the user/seller
            $seller = User::findOrFail($id);

            // Handle includes for profile picture
            $includes = array_filter(explode(',', $request->query('include', '')));

            if (in_array('profile_picture', $includes) && $seller->profile_picture_id) {
                $seller->load('profilePicture');
            }

            // Get active (approved) properties belonging to this seller
            $properties = Estate::where('user_id', $id)
                ->where('status', 'approved')
                ->with(['category', 'location'])
                ->orderBy('created_at', 'desc')
                ->get();

            // Format the response
            return response()->json([
                'success' => true,
                'data' => [
                    'seller' => $this->formatSellerData($seller),
                    'properties' => $properties->map(function($property) {
                        return $this->formatPropertyData($property);
                    })->values()
                ]
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Seller not found',
                'error' => 'The requested seller does not exist'
            ], 404);

        } catch (\Exception $e) {
            \Log::error('Seller profile fetch error: ' . $e->getMessage(), [
                'seller_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching seller profile',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error'
            ], 500);
        }
    }

    /**
     * Format seller data for public display
     *
     * @param User $seller
     * @return array
     */
    private function formatSellerData(User $seller): array
    {
        $data = [
            'id' => $seller->id,
            'name' => $seller->name ?? trim(($seller->first_name ?? '') . ' ' . ($seller->last_name ?? '')),
            'phone' => $seller->show_phone ? $seller->phone : null,
            'type' => $seller->role === 'company-user' ? 'Céges felhasználó' : 'Magánszemély',
            'bio' => $seller->bio ?? null,
            'profile_picture' => null,
            'created_at' => $seller->created_at,
            'updated_at' => $seller->updated_at
        ];

        // Add profile picture if loaded
        if ($seller->relationLoaded('profilePicture') && $seller->profilePicture) {
            $data['profile_picture'] = [
                'id' => $seller->profilePicture->id,
                'url' => $seller->profilePicture->url,
                'name' => $seller->profilePicture->name
            ];
        }

        // Note: email is intentionally excluded for privacy
        // Only show phone if user has enabled show_phone

        return $data;
    }

    /**
     * Format property data for listing
     *
     * @param Estate $property
     * @return array
     */
    private function formatPropertyData(Estate $property): array
    {
        // Calculate formatted price
        $formattedPrice = number_format($property->price, 0, '', ' ') . ' Ft';
        if ($property->price_type === 'per_month') {
            $formattedPrice .= '/hó';
        }

        return [
            'id' => $property->id,
            'name' => $property->name,
            'slug' => $property->slug,
            'listing_type' => $property->listing_type,
            'price' => $property->price,
            'formatted_price' => $formattedPrice,
            'status' => $property->status,
            'category' => $property->category ? [
                'id' => $property->category->id,
                'name' => $property->category->name,
                'slug' => $property->category->slug ?? null
            ] : null,
            'location' => $property->location ? [
                'id' => $property->location->id,
                'name' => $property->location->name,
                'slug' => $property->location->slug ?? null
            ] : null,
            'address' => $this->getFilteredAddress($property),
            'zip' => $this->getFilteredZip($property),
            'custom_attributes' => $property->custom_attributes ?? [],
            'photos' => collect($property->photos ?? [])->map(function($photo) {
                return [
                    'id' => $photo['id'] ?? null,
                    'url' => $photo['url'] ?? null,
                    'order' => $photo['order'] ?? 0
                ];
            })->values()->toArray(),
            'created_at' => $property->created_at,
            'updated_at' => $property->updated_at
        ];
    }

    /**
     * Get filtered address based on privacy settings
     *
     * @param Estate $property
     * @return string|null
     */
    private function getFilteredAddress(Estate $property): ?string
    {
        $addressData = $property->address_data;

        if (!$addressData || !is_array($addressData)) {
            return $property->address;
        }

        $displayMode = $addressData['display_mode'] ?? 'street';

        switch ($displayMode) {
            case 'exact':
            case 'street':
            case 'street_only':
                return $addressData['street'] ?? $property->address;
            case 'city_only':
                return null;
            default:
                return $addressData['street'] ?? $property->address;
        }
    }

    /**
     * Get filtered zip code based on privacy settings
     *
     * @param Estate $property
     * @return string|null
     */
    private function getFilteredZip(Estate $property): ?string
    {
        $addressData = $property->address_data;

        if (!$addressData || !is_array($addressData)) {
            return $property->zip;
        }

        $displayMode = $addressData['display_mode'] ?? 'street';

        switch ($displayMode) {
            case 'exact':
            case 'street':
                return $addressData['zip'] ?? $property->zip;
            case 'street_only':
            case 'city_only':
                return null;
            default:
                return $addressData['zip'] ?? $property->zip;
        }
    }
}
