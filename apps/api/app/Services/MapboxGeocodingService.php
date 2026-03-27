<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MapboxGeocodingService
{
    private ?string $accessToken;
    private string $baseUrl = 'https://api.mapbox.com/geocoding/v5/mapbox.places';

    public function __construct()
    {
        $this->accessToken = config('services.mapbox.token') ?? '';
    }

    /**
     * Geocode an address to get coordinates
     *
     * @param string $address Full address string
     * @param string|null $country Country code (e.g., 'hu' for Hungary)
     * @return array|null Returns [lng, lat] or null if not found
     */
    public function geocode(string $address, ?string $country = 'hu'): ?array
    {
        if (empty($address) || empty($this->accessToken)) {
            return null;
        }

        try {
            $encodedAddress = urlencode($address);
            $url = "{$this->baseUrl}/{$encodedAddress}.json";

            $params = [
                'access_token' => $this->accessToken,
                'limit' => 1,
                'types' => 'address,place',
                'language' => 'hu',
            ];

            if ($country) {
                $params['country'] = $country;
            }

            $response = Http::get($url, $params);

            if (!$response->successful()) {
                Log::warning('Mapbox geocoding API error', [
                    'address' => $address,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return null;
            }

            $data = $response->json();

            if (empty($data['features'])) {
                Log::info('Mapbox geocoding: no results', ['address' => $address]);
                return null;
            }

            // Mapbox returns coordinates in [lng, lat] format
            $coordinates = $data['features'][0]['center'] ?? null;

            if ($coordinates && count($coordinates) === 2) {
                return [
                    'lng' => $coordinates[0],
                    'lat' => $coordinates[1],
                ];
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Mapbox geocoding exception', [
                'address' => $address,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Build full address string from estate data
     */
    public function buildAddressString(array $addressData, ?string $locationName = null): string
    {
        $parts = [];

        // Add street and house number
        if (!empty($addressData['street'])) {
            $street = $addressData['street'];
            if (!empty($addressData['house_number'])) {
                $street .= ' ' . $addressData['house_number'];
            }
            $parts[] = $street;
        }

        // Add zip code
        if (!empty($addressData['zip'])) {
            $parts[] = $addressData['zip'];
        }

        // Add city/location name
        if ($locationName) {
            $parts[] = $locationName;
        }

        // Add country
        $parts[] = 'Magyarország';

        return implode(', ', $parts);
    }
}
