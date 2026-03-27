<?php

namespace App\Observers;

use App\Modules\Estates\Models\Estate;
use App\Services\NewsletterAutomationService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class EstateObserver
{
    /**
     * Handle the Estate "created" event.
     * Track new listings for newsletter purposes.
     */
    public function created(Estate $estate): void
    {
        $this->incrementNewListingsCounter();

        // Trigger automation for listing creator
        // Wrapped in try-catch to prevent newsletter issues from blocking estate creation
        try {
            if ($estate->user) {
                app(NewsletterAutomationService::class)->trigger(
                    'listing_created',
                    $estate->user,
                    $estate->id,
                    Estate::class
                );
            }
        } catch (\Exception $e) {
            Log::error('Newsletter automation failed for estate creation', [
                'estate_id' => $estate->id,
                'user_id' => $estate->user_id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle the Estate "updated" event.
     * Track when estates get published (status changes to active).
     */
    public function updated(Estate $estate): void
    {
        // Check if estate was just published
        if ($estate->wasChanged('status') && $estate->status === 'active') {
            $this->incrementNewListingsCounter();

            Log::info('Estate published - counted for newsletter', [
                'estate_id' => $estate->id,
                'name' => $estate->name,
            ]);

            // Trigger automation for listing creator
            // Wrapped in try-catch to prevent newsletter issues from blocking estate updates
            try {
                if ($estate->user) {
                    app(NewsletterAutomationService::class)->trigger(
                        'listing_published',
                        $estate->user,
                        $estate->id,
                        Estate::class
                    );
                }
            } catch (\Exception $e) {
                Log::error('Newsletter automation failed for estate publish', [
                    'estate_id' => $estate->id,
                    'user_id' => $estate->user_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Check for price drop
        if ($estate->wasChanged('price') && $estate->getOriginal('price') > $estate->price) {
            $this->triggerPriceDropAutomations($estate);
        }
    }

    /**
     * Trigger price drop automations for users who saved this listing
     */
    protected function triggerPriceDropAutomations(Estate $estate): void
    {
        // This would need a favorites/saved listings table
        // For now, just log it
        Log::info('Price dropped on estate', [
            'estate_id' => $estate->id,
            'old_price' => $estate->getOriginal('price'),
            'new_price' => $estate->price,
        ]);
    }

    /**
     * Increment daily counter for new listings.
     * This counter is used by scheduled newsletter generation.
     */
    protected function incrementNewListingsCounter(): void
    {
        $cacheKey = 'newsletter_new_listings_count_' . now()->format('Y-m-d');

        // Increment the counter (expires at midnight)
        $count = Cache::get($cacheKey, 0);
        Cache::put($cacheKey, $count + 1, now()->endOfDay());
    }

    /**
     * Get the count of new listings for today.
     */
    public static function getTodaysNewListingsCount(): int
    {
        $cacheKey = 'newsletter_new_listings_count_' . now()->format('Y-m-d');
        return Cache::get($cacheKey, 0);
    }
}
