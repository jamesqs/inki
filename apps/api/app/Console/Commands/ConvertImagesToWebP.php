<?php

namespace App\Console\Commands;

use App\Modules\Media\Models\Media;
use App\Modules\Estates\Models\Estate;
use App\Services\ImageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ConvertImagesToWebP extends Command
{
    protected $signature = 'images:convert-to-webp
                            {--disk=digitalocean : The storage disk to use}
                            {--dry-run : Show what would be converted without actually converting}
                            {--batch=50 : Number of images to process per batch}';

    protected $description = 'Convert all existing JPEG/PNG images to WebP format';

    private int $totalImages = 0;
    private int $processedImages = 0;
    private int $successCount = 0;
    private int $errorCount = 0;
    private int $skippedCount = 0;

    public function handle(): int
    {
        $disk = $this->option('disk');
        $dryRun = $this->option('dry-run');
        $batchSize = (int) $this->option('batch');

        $this->info('');
        $this->info('╔════════════════════════════════════════════════════════════╗');
        $this->info('║           WebP Image Conversion Script                     ║');
        $this->info('╠════════════════════════════════════════════════════════════╣');
        $this->info("║  Disk: {$disk}");
        $this->info("║  Mode: " . ($dryRun ? 'DRY RUN (no changes)' : 'LIVE'));
        $this->info('╚════════════════════════════════════════════════════════════╝');
        $this->info('');

        // Step 1: Process Media table
        $this->processMediaTable($disk, $dryRun, $batchSize);

        // Step 2: Process Estate photos JSON
        $this->processEstatePhotos($disk, $dryRun, $batchSize);

        // Final Summary
        $this->info('');
        $this->info('╔════════════════════════════════════════════════════════════╗');
        $this->info('║                    FINAL SUMMARY                           ║');
        $this->info('╠════════════════════════════════════════════════════════════╣');
        $this->info("║  Total processed: {$this->processedImages}");
        $this->info("║  ✓ Successfully converted: {$this->successCount}");
        $this->info("║  ✗ Errors: {$this->errorCount}");
        $this->info("║  ○ Skipped (already WebP): {$this->skippedCount}");
        $this->info('╚════════════════════════════════════════════════════════════╝');
        $this->info('');

        return Command::SUCCESS;
    }

    private function processMediaTable(string $disk, bool $dryRun, int $batchSize): void
    {
        $this->info('');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('  STEP 1: Processing Media Table');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        // Count convertible images
        $query = Media::whereIn('mime_type', ['image/jpeg', 'image/png', 'image/jpg'])
            ->where('disk', $disk);

        $totalMedia = $query->count();

        if ($totalMedia === 0) {
            $this->info('  No JPEG/PNG images found in Media table.');
            return;
        }

        $this->info("  Found {$totalMedia} images to convert.");
        $this->info('');

        $bar = $this->output->createProgressBar($totalMedia);
        $bar->setFormat("  %current%/%max% [%bar%] %percent:3s%% | %message%");
        $bar->setMessage('Starting...');
        $bar->start();

        Media::whereIn('mime_type', ['image/jpeg', 'image/png', 'image/jpg'])
            ->where('disk', $disk)
            ->chunkById($batchSize, function ($medias) use ($disk, $dryRun, $bar) {
                foreach ($medias as $media) {
                    $this->processedImages++;
                    $bar->setMessage("Processing: {$media->file_name}");

                    try {
                        if ($dryRun) {
                            $bar->setMessage("Would convert: {$media->file_name}");
                            $this->successCount++;
                        } else {
                            $this->convertMediaToWebP($media, $disk);
                        }
                    } catch (\Exception $e) {
                        $this->errorCount++;
                        $bar->setMessage("Error: {$media->file_name}");
                        \Log::error("WebP conversion failed for Media #{$media->id}: " . $e->getMessage());
                    }

                    $bar->advance();
                }
            });

        $bar->setMessage('Complete!');
        $bar->finish();
        $this->info('');
    }

    private function convertMediaToWebP(Media $media, string $disk): void
    {
        $storage = Storage::disk($disk);
        $oldPath = $media->path;

        // Check if file exists
        if (!$storage->exists($oldPath)) {
            $this->skippedCount++;
            return;
        }

        // Download the file
        $contents = $storage->get($oldPath);
        $tempFile = tempnam(sys_get_temp_dir(), 'webp_');
        file_put_contents($tempFile, $contents);

        // Convert to WebP
        $webpData = ImageService::convertToWebP($tempFile, $media->mime_type);

        // Clean up temp file
        @unlink($tempFile);

        if ($webpData === false) {
            throw new \Exception('WebP conversion failed');
        }

        // Generate new path with .webp extension
        $newPath = preg_replace('/\.(jpe?g|png)$/i', '.webp', $oldPath);
        $newFileName = preg_replace('/\.(jpe?g|png)$/i', '.webp', $media->file_name);

        // Upload WebP file
        $storage->put($newPath, $webpData, 'public');

        // Get new URL
        $newUrl = $storage->url($newPath);

        // Update database record
        $media->update([
            'path' => $newPath,
            'file_name' => $newFileName,
            'mime_type' => 'image/webp',
            'extension' => 'webp',
            'size' => strlen($webpData),
            'url' => $newUrl,
        ]);

        // Delete old file
        if ($oldPath !== $newPath) {
            $storage->delete($oldPath);
        }

        $this->successCount++;
    }

    private function processEstatePhotos(string $disk, bool $dryRun, int $batchSize): void
    {
        $this->info('');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('  STEP 2: Updating Estate Photos URLs');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        // Find estates with photos that have old extensions in URLs
        $estates = Estate::whereNotNull('photos')
            ->where('photos', '!=', '[]')
            ->get();

        $updateCount = 0;

        foreach ($estates as $estate) {
            $photos = $estate->photos;
            if (!is_array($photos) || empty($photos)) {
                continue;
            }

            $updated = false;
            foreach ($photos as &$photo) {
                if (isset($photo['url']) && preg_match('/\.(jpe?g|png)$/i', $photo['url'])) {
                    // Check if the corresponding Media record was converted
                    if (isset($photo['id'])) {
                        $media = Media::find($photo['id']);
                        if ($media && $media->extension === 'webp') {
                            $photo['url'] = $media->url;
                            $updated = true;
                        }
                    }
                }
            }

            if ($updated && !$dryRun) {
                $estate->update(['photos' => $photos]);
                $updateCount++;
            } elseif ($updated && $dryRun) {
                $updateCount++;
            }
        }

        $this->info("  Updated {$updateCount} estate photo URLs.");
    }
}
