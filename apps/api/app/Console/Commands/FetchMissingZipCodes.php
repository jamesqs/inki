<?php

namespace App\Console\Commands;

use App\Modules\Locations\Models\Location;
use App\Modules\Locations\Models\ZipCode;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FetchMissingZipCodes extends Command
{
    protected $signature = 'locations:fetch-zip-codes
                            {--dry-run : Show what would be done without making changes}
                            {--all : Fetch for all locations, not just missing ones}';

    protected $description = 'Fetch missing zip codes for locations from zippopotam.us API';

    private array $zipCodeCache = [];

    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $fetchAll = $this->option('all');

        $this->info('Fetching Hungarian zip code data...');

        // First, build a cache of all Hungarian zip codes and their places
        $this->buildZipCodeCache();

        if (empty($this->zipCodeCache)) {
            $this->error('Failed to build zip code cache. Aborting.');
            return 1;
        }

        $this->info('Found ' . count($this->zipCodeCache) . ' unique place names in zip code data.');

        // Get locations to process
        $query = Location::query();
        if (!$fetchAll) {
            $query->whereDoesntHave('zipCodes');
        }

        $locations = $query->get();
        $this->info('Processing ' . $locations->count() . ' locations...');

        $bar = $this->output->createProgressBar($locations->count());
        $bar->start();

        $found = 0;
        $notFound = [];
        $created = 0;

        foreach ($locations as $location) {
            $bar->advance();

            // Normalize location name for matching
            $normalizedName = $this->normalizeName($location->name);

            // Try to find zip codes for this location
            $matchedZips = $this->findZipCodesForLocation($location->name, $normalizedName);

            if (!empty($matchedZips)) {
                $found++;

                foreach ($matchedZips as $zipCode) {
                    // Check if this zip-location pair already exists
                    $exists = ZipCode::where('zip_code', $zipCode)
                        ->where('location_id', $location->id)
                        ->exists();

                    if (!$exists) {
                        if ($dryRun) {
                            $this->line("\n  Would add: {$zipCode} -> {$location->name}");
                        } else {
                            ZipCode::create([
                                'zip_code' => $zipCode,
                                'location_id' => $location->id,
                            ]);
                        }
                        $created++;
                    }
                }
            } else {
                $notFound[] = $location->name;
            }
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("Summary:");
        $this->info("  - Locations with zip codes found: {$found}");
        $this->info("  - New zip code entries " . ($dryRun ? 'would be ' : '') . "created: {$created}");
        $this->info("  - Locations without match: " . count($notFound));

        if (count($notFound) > 0 && count($notFound) <= 50) {
            $this->warn("\nLocations not found:");
            foreach ($notFound as $name) {
                $this->line("  - {$name}");
            }
        } elseif (count($notFound) > 50) {
            $this->warn("\nFirst 50 locations not found:");
            foreach (array_slice($notFound, 0, 50) as $name) {
                $this->line("  - {$name}");
            }
        }

        return 0;
    }

    private function buildZipCodeCache(): void
    {
        $this->info('Building zip code cache from API (this may take a while)...');

        // Hungarian zip codes range from 1000 to 9999
        $bar = $this->output->createProgressBar(9000);
        $bar->start();

        for ($zip = 1000; $zip <= 9999; $zip++) {
            $zipStr = str_pad($zip, 4, '0', STR_PAD_LEFT);

            try {
                $response = Http::timeout(5)->get("https://api.zippopotam.us/hu/{$zipStr}");

                if ($response->successful()) {
                    $data = $response->json();

                    if (isset($data['places']) && is_array($data['places'])) {
                        foreach ($data['places'] as $place) {
                            $placeName = $place['place name'] ?? null;
                            if ($placeName) {
                                $normalizedName = $this->normalizeName($placeName);

                                if (!isset($this->zipCodeCache[$normalizedName])) {
                                    $this->zipCodeCache[$normalizedName] = [];
                                }

                                if (!in_array($zipStr, $this->zipCodeCache[$normalizedName])) {
                                    $this->zipCodeCache[$normalizedName][] = $zipStr;
                                }

                                // Also store original name
                                if (!isset($this->zipCodeCache[$placeName])) {
                                    $this->zipCodeCache[$placeName] = [];
                                }
                                if (!in_array($zipStr, $this->zipCodeCache[$placeName])) {
                                    $this->zipCodeCache[$placeName][] = $zipStr;
                                }
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                // Skip failed requests
            }

            $bar->advance();

            // Small delay to avoid rate limiting
            usleep(50000); // 50ms
        }

        $bar->finish();
        $this->newLine();
    }

    private function findZipCodesForLocation(string $originalName, string $normalizedName): array
    {
        // Try exact match first
        if (isset($this->zipCodeCache[$originalName])) {
            return $this->zipCodeCache[$originalName];
        }

        // Try normalized match
        if (isset($this->zipCodeCache[$normalizedName])) {
            return $this->zipCodeCache[$normalizedName];
        }

        // Try fuzzy matching
        foreach ($this->zipCodeCache as $cacheName => $zips) {
            $cacheNormalized = $this->normalizeName($cacheName);

            // Check if names are similar enough
            if ($this->isSimilar($normalizedName, $cacheNormalized)) {
                return $zips;
            }
        }

        return [];
    }

    private function normalizeName(string $name): string
    {
        // Convert to lowercase
        $name = Str::lower($name);

        // Remove common suffixes
        $name = preg_replace('/\s+(község|város|nagyközség|falu)$/u', '', $name);

        // Remove district info (e.g., "Budapest I. kerület" -> "budapest")
        $name = preg_replace('/\s+[IVXLCDM]+\.\s*kerület$/ui', '', $name);

        // Replace Hungarian accented characters with ASCII equivalents
        $name = $this->removeAccents($name);

        // Remove extra whitespace
        $name = preg_replace('/\s+/', ' ', trim($name));

        return $name;
    }

    private function removeAccents(string $string): string
    {
        $map = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ö' => 'o', 'ő' => 'o',
            'ú' => 'u', 'ü' => 'u', 'ű' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ö' => 'O', 'Ő' => 'O',
            'Ú' => 'U', 'Ü' => 'U', 'Ű' => 'U',
        ];

        return strtr($string, $map);
    }

    private function isSimilar(string $a, string $b): bool
    {
        // Exact match
        if ($a === $b) {
            return true;
        }

        // Check if one contains the other
        if (str_contains($a, $b) || str_contains($b, $a)) {
            return true;
        }

        // Levenshtein distance for short strings
        if (strlen($a) <= 15 && strlen($b) <= 15) {
            $distance = levenshtein($a, $b);
            $maxLen = max(strlen($a), strlen($b));

            // Allow ~20% difference
            return $distance <= ceil($maxLen * 0.2);
        }

        return false;
    }
}
