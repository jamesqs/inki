<?php

namespace App\Console\Commands;

use App\Modules\Locations\Models\Location;
use App\Modules\Locations\Models\ZipCode;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportZipCodesFromCsv extends Command
{
    protected $signature = 'locations:import-zip-codes
                            {--dry-run : Show what would be done without making changes}';

    protected $description = 'Import zip codes from GeoNames database (fast, offline after download)';

    public function handle()
    {
        $dryRun = $this->option('dry-run');

        $this->info('Downloading Hungarian zip code data from GeoNames...');

        // Download Hungarian postal codes from GeoNames
        $url = 'https://download.geonames.org/export/zip/HU.zip';
        $tempZip = storage_path('app/hu_zipcodes.zip');
        $tempDir = storage_path('app/hu_zipcodes');

        try {
            // Download the zip file
            $response = Http::timeout(30)->get($url);

            if (!$response->successful()) {
                $this->error('Failed to download zip code data.');
                return 1;
            }

            file_put_contents($tempZip, $response->body());
            $this->info('Downloaded zip file.');

            // Extract the zip
            $zip = new \ZipArchive();
            if ($zip->open($tempZip) === true) {
                @mkdir($tempDir, 0755, true);
                $zip->extractTo($tempDir);
                $zip->close();
                $this->info('Extracted zip file.');
            } else {
                $this->error('Failed to extract zip file.');
                return 1;
            }

            // Read the TSV file
            $tsvFile = $tempDir . '/HU.txt';
            if (!file_exists($tsvFile)) {
                $this->error('TSV file not found in archive.');
                return 1;
            }

            // Parse the data
            // GeoNames format: country_code, postal_code, place_name, admin_name1, admin_code1, admin_name2, admin_code2, admin_name3, admin_code3, latitude, longitude, accuracy
            $zipData = [];
            $handle = fopen($tsvFile, 'r');
            while (($line = fgets($handle)) !== false) {
                $fields = explode("\t", trim($line));
                if (count($fields) >= 3) {
                    $postalCode = $fields[1];
                    $placeName = $fields[2];

                    if (!isset($zipData[$placeName])) {
                        $zipData[$placeName] = [];
                    }
                    if (!in_array($postalCode, $zipData[$placeName])) {
                        $zipData[$placeName][] = $postalCode;
                    }
                }
            }
            fclose($handle);

            $this->info('Parsed ' . count($zipData) . ' unique place names.');

            // Clean up temp files
            @unlink($tempZip);
            @unlink($tsvFile);
            @rmdir($tempDir);

            // Now match with our locations
            $locations = Location::whereDoesntHave('zipCodes')->get();
            $this->info('Processing ' . $locations->count() . ' locations without zip codes...');

            $bar = $this->output->createProgressBar($locations->count());
            $bar->start();

            $found = 0;
            $notFound = [];
            $created = 0;

            // Build normalized lookup
            $normalizedZipData = [];
            foreach ($zipData as $placeName => $zips) {
                $normalized = $this->normalizeName($placeName);
                $normalizedZipData[$normalized] = $zips;
                $normalizedZipData[$placeName] = $zips;
            }

            foreach ($locations as $location) {
                $bar->advance();

                $matchedZips = $this->findZipCodes($location->name, $normalizedZipData);

                if (!empty($matchedZips)) {
                    $found++;

                    foreach ($matchedZips as $zipCode) {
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

            if (count($notFound) > 0 && $this->option('verbose')) {
                $this->warn("\nLocations not found:");
                foreach ($notFound as $name) {
                    $this->line("  - {$name}");
                }
            }

            return 0;

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
    }

    private function findZipCodes(string $locationName, array $zipData): array
    {
        // Try exact match
        if (isset($zipData[$locationName])) {
            return $zipData[$locationName];
        }

        // Try normalized match
        $normalized = $this->normalizeName($locationName);
        if (isset($zipData[$normalized])) {
            return $zipData[$normalized];
        }

        // Try fuzzy match
        foreach ($zipData as $placeName => $zips) {
            if ($this->isSimilar($normalized, $this->normalizeName($placeName))) {
                return $zips;
            }
        }

        return [];
    }

    private function normalizeName(string $name): string
    {
        $name = Str::lower($name);
        $name = preg_replace('/\s+(község|város|nagyközség|falu)$/u', '', $name);
        $name = preg_replace('/\s+[IVXLCDM]+\.\s*kerület$/ui', '', $name);
        $name = $this->removeAccents($name);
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
        if ($a === $b) return true;
        if (str_contains($a, $b) || str_contains($b, $a)) return true;

        if (strlen($a) <= 20 && strlen($b) <= 20) {
            $distance = levenshtein($a, $b);
            return $distance <= 2;
        }
        return false;
    }
}
