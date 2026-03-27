<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNewsletterPreference extends Model
{
    protected $fillable = [
        'user_id',
        'weekly_digest',
        'featured_properties',
        'price_alerts',
        'new_listings',
        'marketing_emails',
        'preferred_categories',
        'preferred_locations',
        'min_price',
        'max_price',
        // Seller-specific notifications
        'seller_statistics',
        'seller_listing_alerts',
        'seller_price_suggestions',
        'seller_reminders',
    ];

    protected $casts = [
        'weekly_digest' => 'boolean',
        'featured_properties' => 'boolean',
        'price_alerts' => 'boolean',
        'new_listings' => 'boolean',
        'marketing_emails' => 'boolean',
        'preferred_categories' => 'array',
        'preferred_locations' => 'array',
        'min_price' => 'integer',
        'max_price' => 'integer',
        // Seller-specific notifications
        'seller_statistics' => 'boolean',
        'seller_listing_alerts' => 'boolean',
        'seller_price_suggestions' => 'boolean',
        'seller_reminders' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if user is subscribed to any newsletter type
     */
    public function isSubscribedToAny(): bool
    {
        return $this->weekly_digest
            || $this->featured_properties
            || $this->price_alerts
            || $this->new_listings
            || $this->marketing_emails;
    }
}
