<?php

namespace App\Console\Commands;

use App\Modules\Estates\Models\Estate;
use App\Services\MapboxGeocodingService;
use Illuminate\Console\Command;

class GeocodeEstates extends Command
{
    protected $signature = 'estates:geocode
                            {--limit=100 : Maximum number of estates to geocode}
                            {--force : Geocode even if coordinates already exist}
                            {--dry-run : Show what would be geocoded without making changes}';

    protected $description = 'Geocode estate addresses using Mapbox API';

    private MapboxGeocodingService $geocodingService;

    public function __construct(MapboxGeocodingService $geocodingService)
    {
        parent::__construct();
        $this->geocodingService = $geocodingService;
    }

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $force = $this->option('force');
        $dryRun = $this->option('dry-run');

        $this->info("Geocoding estates (limit: {$limit}, force: " . ($force ? 'yes' : 'no') . ", dry-run: " . ($dryRun ? 'yes' : 'no') . ")");

        // Build query
        $query = Estate::query()
            ->with('location')
            ->whereNotNull('address_data');

        if (!$force) {
            // Only estates without coordinates
            $query->where(function ($q) {
                $q->whereNull('address_data->coordinates->lat')
                  ->orWhereNull('address_data->coordinates->lng');
            });
        }

        $estates = $query->limit($limit)->get();

        if ($estates->isEmpty()) {
            $this->info('No estates to geocode.');
            return Command::SUCCESS;
        }

        $this->info("Found {$estates->count()} estates to process.");

        $bar = $this->output->createProgressBar($estates->count());
        $bar->start();

        $success = 0;
        $failed = 0;
        $skipped = 0;

        foreach ($estates as $estate) {
            $addressData = $estate->address_data ?? [];

            // Build address string
            $locationName = $estate->location?->name;
            $addressString = $this->geocodingService->buildAddressString($addressData, $locationName);

            if (empty(trim($addressString)) || $addressString === 'Magyarország') {
                $skipped++;
                $bar->advance();
                continue;
            }

            if ($dryRun) {
                $this->newLine();
                $this->line("  Would geocode: {$addressString}");
                $bar->advance();
                continue;
            }

            // Geocode the address
            $coordinates = $this->geocodingService->geocode($addressString);

            if ($coordinates) {
                // Update estate with coordinates
                $addressData['coordinates'] = $coordinates;
                $estate->address_data = $addressData;
                $estate->save();
                $success++;
            } else {
                $failed++;
                $this->newLine();
                $this->warn("  Failed to geocode: {$addressString}");
            }

            $bar->advance();

            // Rate limiting: Mapbox free tier allows 100,000 requests/month
            // Adding a small delay to be respectful
            usleep(100000); // 100ms delay between requests
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("Geocoding complete:");
        $this->line("  - Success: {$success}");
        $this->line("  - Failed: {$failed}");
        $this->line("  - Skipped (no address): {$skipped}");

        return Command::SUCCESS;
    }
}
