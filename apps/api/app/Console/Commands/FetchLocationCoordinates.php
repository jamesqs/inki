<?php

namespace App\Console\Commands;

use App\Modules\Counties\Models\County;
use App\Modules\Locations\Models\Location;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class FetchLocationCoordinates extends Command
{
    protected $signature = 'locations:fetch-coordinates {--limit=100 : Number of locations to process} {--all : Process all locations, not just those without coordinates} {--dry-run : Show changes without applying}';
    protected $description = 'Fetch coordinates for locations using OpenStreetMap Nominatim API';

    // Hungarian county name mappings (Nominatim returns these)
    private array $countyMappings = [
        'Bács-Kiskun vármegye' => 'Bács-Kiskun',
        'Bács-Kiskun megye' => 'Bács-Kiskun',
        'Baranya vármegye' => 'Baranya',
        'Baranya megye' => 'Baranya',
        'Békés vármegye' => 'Békés',
        'Békés megye' => 'Békés',
        'Borsod-Abaúj-Zemplén vármegye' => 'Borsod-Abaúj-Zemplén',
        'Borsod-Abaúj-Zemplén megye' => 'Borsod-Abaúj-Zemplén',
        'Csongrád-Csanád vármegye' => 'Csongrád-Csanád',
        'Csongrád-Csanád megye' => 'Csongrád-Csanád',
        'Csongrád vármegye' => 'Csongrád-Csanád',
        'Csongrád megye' => 'Csongrád-Csanád',
        'Fejér vármegye' => 'Fejér',
        'Fejér megye' => 'Fejér',
        'Győr-Moson-Sopron vármegye' => 'Győr-Moson-Sopron',
        'Győr-Moson-Sopron megye' => 'Győr-Moson-Sopron',
        'Hajdú-Bihar vármegye' => 'Hajdú-Bihar',
        'Hajdú-Bihar megye' => 'Hajdú-Bihar',
        'Heves vármegye' => 'Heves',
        'Heves megye' => 'Heves',
        'Jász-Nagykun-Szolnok vármegye' => 'Jász-Nagykun-Szolnok',
        'Jász-Nagykun-Szolnok megye' => 'Jász-Nagykun-Szolnok',
        'Komárom-Esztergom vármegye' => 'Komárom-Esztergom',
        'Komárom-Esztergom megye' => 'Komárom-Esztergom',
        'Nógrád vármegye' => 'Nógrád',
        'Nógrád megye' => 'Nógrád',
        'Pest vármegye' => 'Pest',
        'Pest megye' => 'Pest',
        'Somogy vármegye' => 'Somogy',
        'Somogy megye' => 'Somogy',
        'Szabolcs-Szatmár-Bereg vármegye' => 'Szabolcs-Szatmár-Bereg',
        'Szabolcs-Szatmár-Bereg megye' => 'Szabolcs-Szatmár-Bereg',
        'Tolna vármegye' => 'Tolna',
        'Tolna megye' => 'Tolna',
        'Vas vármegye' => 'Vas',
        'Vas megye' => 'Vas',
        'Veszprém vármegye' => 'Veszprém',
        'Veszprém megye' => 'Veszprém',
        'Zala vármegye' => 'Zala',
        'Zala megye' => 'Zala',
        'Budapest' => 'Pest',
    ];

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $processAll = $this->option('all');
        $dryRun = $this->option('dry-run');

        $this->info("Fetching coordinates using Nominatim API");
        $this->info("Limit: {$limit} locations" . ($dryRun ? ' (DRY RUN)' : ''));

        // Load counties
        $counties = County::pluck('id', 'name')->toArray();

        // Get locations to process
        $query = Location::query()->orderBy('name');

        if (!$processAll) {
            // Only process locations without coordinates
            $query->whereNull('lat')->orWhereNull('lng');
        }

        $locations = $query->limit($limit)->get();

        $this->info("Processing {$locations->count()} locations...\n");

        $updated = 0;
        $countyFixed = 0;
        $failed = 0;
        $skipped = 0;

        $bar = $this->output->createProgressBar($locations->count());
        $bar->start();

        foreach ($locations as $location) {
            $bar->advance();

            // Query Nominatim
            $result = $this->getLocationFromNominatim($location->name);

            if (!$result) {
                $failed++;
                continue;
            }

            $updateData = [];

            // Update coordinates
            if ($result['lat'] && $result['lng']) {
                $updateData['lat'] = $result['lat'];
                $updateData['lng'] = $result['lng'];
            }

            // Also fix county if needed
            if ($result['county']) {
                $mappedCounty = $this->countyMappings[$result['county']] ?? null;
                if ($mappedCounty) {
                    $countyId = $counties[$mappedCounty] ?? null;
                    if ($countyId && $location->county_id !== $countyId) {
                        $updateData['county_id'] = $countyId;
                        $countyFixed++;
                    }
                }
            }

            if (empty($updateData)) {
                $skipped++;
                continue;
            }

            // Update
            if (!$dryRun) {
                $location->update($updateData);
            }

            $this->newLine();
            $coordInfo = isset($updateData['lat']) ? " [{$updateData['lat']}, {$updateData['lng']}]" : "";
            $countyInfo = isset($updateData['county_id']) ? " (county fixed)" : "";
            $this->line("  ✓ {$location->name}{$coordInfo}{$countyInfo}");
            $updated++;

            // Rate limiting - Nominatim requires 1 request per second
            usleep(1100000); // 1.1 seconds
        }

        $bar->finish();
        $this->newLine(2);

        // Summary
        $this->info("==================================================");
        $this->info("Summary:");
        $this->info("  Updated with coordinates: {$updated}");
        $this->info("  County also fixed: {$countyFixed}");
        $this->info("  API failed: {$failed}");
        $this->info("  Skipped (no changes): {$skipped}");

        // Show stats
        $this->newLine();
        $withCoords = Location::whereNotNull('lat')->whereNotNull('lng')->count();
        $total = Location::count();
        $this->info("Locations with coordinates: {$withCoords} / {$total}");

        if ($dryRun) {
            $this->warn("\n⚠ This was a DRY RUN. Run without --dry-run to apply changes.");
        }

        return self::SUCCESS;
    }

    private function getLocationFromNominatim(string $cityName): ?array
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'InkiAdmin/1.0 (admin@inki.hu)',
                ])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $cityName . ', Hungary',
                    'format' => 'json',
                    'addressdetails' => 1,
                    'limit' => 1,
                    'accept-language' => 'hu',
                ]);

            if (!$response->successful()) {
                return null;
            }

            $data = $response->json();

            if (empty($data)) {
                return null;
            }

            $item = $data[0];
            $address = $item['address'] ?? [];

            return [
                'lat' => $item['lat'] ?? null,
                'lng' => $item['lon'] ?? null,
                'county' => $address['county'] ?? $address['state'] ?? $address['province'] ?? null,
            ];

        } catch (\Exception $e) {
            return null;
        }
    }
}
