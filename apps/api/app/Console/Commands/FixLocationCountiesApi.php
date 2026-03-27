<?php

namespace App\Console\Commands;

use App\Modules\Counties\Models\County;
use App\Modules\Locations\Models\Location;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class FixLocationCountiesApi extends Command
{
    protected $signature = 'locations:fix-counties-api {--limit=100 : Number of locations to process} {--dry-run : Show changes without applying}';
    protected $description = 'Fix county assignments using OpenStreetMap Nominatim API';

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
        $dryRun = $this->option('dry-run');

        $this->info("🗺️ Fixing county assignments using Nominatim API");
        $this->info("Limit: {$limit} locations" . ($dryRun ? ' (DRY RUN)' : ''));

        // Load counties
        $counties = County::pluck('id', 'name')->toArray();
        $this->info("Loaded " . count($counties) . " counties\n");

        // Get locations with default county (Bács-Kiskun = 1) that need fixing
        $bacsKiskunId = $counties['Bács-Kiskun'] ?? 1;

        $locations = Location::where('county_id', $bacsKiskunId)
            ->orderBy('name')
            ->limit($limit)
            ->get();

        $this->info("Processing {$locations->count()} locations...\n");

        $updated = 0;
        $failed = 0;
        $notFound = 0;
        $alreadyCorrect = 0;

        $bar = $this->output->createProgressBar($locations->count());
        $bar->start();

        foreach ($locations as $location) {
            $bar->advance();

            // Query Nominatim
            $county = $this->getCountyFromNominatim($location->name);

            if (!$county) {
                $failed++;
                continue;
            }

            // Map to our county name
            $mappedCounty = $this->countyMappings[$county] ?? null;

            if (!$mappedCounty) {
                $this->newLine();
                $this->warn("  Unknown county format: {$county} for {$location->name}");
                $notFound++;
                continue;
            }

            $countyId = $counties[$mappedCounty] ?? null;

            if (!$countyId) {
                $notFound++;
                continue;
            }

            // Check if it's already Bács-Kiskun (correct)
            if ($mappedCounty === 'Bács-Kiskun') {
                $alreadyCorrect++;
                continue;
            }

            // Update
            if (!$dryRun) {
                $location->update(['county_id' => $countyId]);
            }

            $this->newLine();
            $this->line("  ✓ {$location->name} -> {$mappedCounty}");
            $updated++;

            // Rate limiting - Nominatim requires 1 request per second
            usleep(1100000); // 1.1 seconds
        }

        $bar->finish();
        $this->newLine(2);

        // Summary
        $this->info("==================================================");
        $this->info("📊 Summary:");
        $this->info("  Updated: {$updated}");
        $this->info("  Already correct (Bács-Kiskun): {$alreadyCorrect}");
        $this->info("  API failed: {$failed}");
        $this->info("  County not found: {$notFound}");

        // Show current distribution
        $this->newLine();
        $this->info("📈 Current county distribution:");
        $distribution = Location::select('county_id', DB::raw('COUNT(*) as count'))
            ->groupBy('county_id')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        foreach ($distribution as $d) {
            $county = County::find($d->county_id);
            $this->line("  {$county->name}: {$d->count}");
        }

        $remaining = Location::where('county_id', $bacsKiskunId)->count();
        $this->newLine();
        $this->info("Remaining in Bács-Kiskun: {$remaining}");

        if ($dryRun) {
            $this->warn("\n⚠ This was a DRY RUN. Run without --dry-run to apply changes.");
        }

        return self::SUCCESS;
    }

    private function getCountyFromNominatim(string $cityName): ?string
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

            $address = $data[0]['address'] ?? [];

            // Try different fields for county
            return $address['county']
                ?? $address['state']
                ?? $address['province']
                ?? null;

        } catch (\Exception $e) {
            return null;
        }
    }
}
