<?php

namespace App\Modules\Estates\Traits;

use Illuminate\Support\Str;

trait GeneratesSlug
{
    /**
     * Generate SEO-friendly slug for the estate
     * Format: {id}-{listing_type}-{category}-{city}-{price}
     * Example: 123-elado-lakas-pecs-28mft
     */
    public function generateSlug(): string
    {
        $parts = [];

        // ID
        $parts[] = $this->id;

        // Listing type (eladó/kiadó)
        if ($this->listing_type) {
            $parts[] = $this->listing_type === 'sale' ? 'elado' : 'kiado';
        }

        // Category name
        if ($this->category) {
            $parts[] = Str::slug($this->category->name);
        }

        // Location/City
        if ($this->location) {
            $parts[] = Str::slug($this->location->name);
        }

        // Price (formatted)
        if ($this->price) {
            $priceInMillions = $this->price / 1000000;
            if ($priceInMillions >= 1) {
                $parts[] = number_format($priceInMillions, 1, '', '') . 'mft';
            } else {
                $priceInThousands = $this->price / 1000;
                $parts[] = number_format($priceInThousands, 0, '', '') . 'eft';
            }
        }

        return implode('-', array_filter($parts));
    }

    /**
     * Update the slug in the database
     */
    public function updateSlug(): bool
    {
        $this->slug = $this->generateSlug();
        return $this->save();
    }

    /**
     * Boot the trait
     */
    protected static function bootGeneratesSlug()
    {
        // Auto-generate slug when estate is approved
        static::updated(function ($estate) {
            if ($estate->isDirty('status') && $estate->status === 'approved') {
                $estate->slug = $estate->generateSlug();
                $estate->saveQuietly(); // Save without triggering events again
            }
        });

        // Regenerate slug when relevant fields change
        static::updated(function ($estate) {
            if ($estate->status === 'approved') {
                $shouldRegenerate = $estate->isDirty(['price', 'listing_type', 'category_id', 'location_id']);

                if ($shouldRegenerate) {
                    $estate->slug = $estate->generateSlug();
                    $estate->saveQuietly();
                }
            }
        });
    }
}
