<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsletterAutomation extends Model
{
    protected $fillable = [
        'name',
        'description',
        'trigger_event',
        'delay_value',
        'delay_unit',
        'newsletter_template_id',
        'email_subject',
        'email_content',
        'recipient_filters',
        'conditions',
        'is_active',
        'priority',
        'total_sent',
        'total_opened',
        'total_clicked',
        'created_by',
    ];

    protected $casts = [
        'recipient_filters' => 'array',
        'conditions' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Available trigger events with their descriptions
     */
    public const TRIGGER_EVENTS = [
        // User lifecycle
        'user_registered' => [
            'name' => 'Felhasználó regisztráció',
            'description' => 'Új felhasználó regisztrál az oldalon',
            'category' => 'user',
        ],
        'user_email_verified' => [
            'name' => 'Email cím megerősítése',
            'description' => 'Felhasználó megerősíti az email címét',
            'category' => 'user',
        ],
        'user_first_login' => [
            'name' => 'Első bejelentkezés',
            'description' => 'Felhasználó először jelentkezik be',
            'category' => 'user',
        ],
        'user_inactive' => [
            'name' => 'Inaktív felhasználó',
            'description' => 'Felhasználó X napja nem volt aktív',
            'category' => 'user',
        ],
        'user_anniversary' => [
            'name' => 'Regisztráció évfordulója',
            'description' => 'Felhasználó regisztrációjának évfordulója',
            'category' => 'user',
        ],

        // Estate/Listing events
        'listing_created' => [
            'name' => 'Hirdetés létrehozva',
            'description' => 'Új hirdetés létrehozása (hirdető kap emailt)',
            'category' => 'listing',
        ],
        'listing_published' => [
            'name' => 'Hirdetés közzétéve',
            'description' => 'Hirdetés jóváhagyva és közzétéve',
            'category' => 'listing',
        ],
        'listing_expired' => [
            'name' => 'Hirdetés lejárt',
            'description' => 'Hirdetés lejárt, megújítás szükséges',
            'category' => 'listing',
        ],
        'listing_expiring_soon' => [
            'name' => 'Hirdetés hamarosan lejár',
            'description' => 'Hirdetés X napon belül lejár',
            'category' => 'listing',
        ],
        'listing_no_views' => [
            'name' => 'Hirdetés nincs megtekintve',
            'description' => 'Hirdetésnek nincs megtekintése X nap után',
            'category' => 'listing',
        ],

        // Engagement events
        'listing_saved' => [
            'name' => 'Hirdetés mentve',
            'description' => 'Felhasználó mentett egy hirdetést',
            'category' => 'engagement',
        ],
        'listing_inquiry_sent' => [
            'name' => 'Érdeklődés elküldve',
            'description' => 'Felhasználó érdeklődést küldött',
            'category' => 'engagement',
        ],
        'search_no_action' => [
            'name' => 'Keresés művelet nélkül',
            'description' => 'Felhasználó keresett de nem nézett meg hirdetést',
            'category' => 'engagement',
        ],

        // Price events
        'price_dropped' => [
            'name' => 'Ár csökkent',
            'description' => 'Mentett hirdetés ára csökkent',
            'category' => 'price',
        ],
        'similar_listing_added' => [
            'name' => 'Hasonló hirdetés',
            'description' => 'Hasonló hirdetés jelent meg a mentett kereséshez',
            'category' => 'price',
        ],

        // Periodic
        'weekly_digest' => [
            'name' => 'Heti összefoglaló',
            'description' => 'Heti hírlevelek küldése',
            'category' => 'periodic',
        ],
        'monthly_digest' => [
            'name' => 'Havi összefoglaló',
            'description' => 'Havi hírlevelek küldése',
            'category' => 'periodic',
        ],
        'new_listings_digest' => [
            'name' => 'Új hirdetések összefoglaló',
            'description' => 'Új hirdetések napi/heti összefoglalója',
            'category' => 'periodic',
        ],
    ];

    /**
     * Get delay in seconds
     */
    public function getDelayInSeconds(): int
    {
        return match ($this->delay_unit) {
            'minutes' => $this->delay_value * 60,
            'hours' => $this->delay_value * 3600,
            'days' => $this->delay_value * 86400,
            'weeks' => $this->delay_value * 604800,
            default => 0,
        };
    }

    /**
     * Get human readable delay
     */
    public function getDelayTextAttribute(): string
    {
        if ($this->delay_value === 0) {
            return 'Azonnal';
        }

        $units = [
            'minutes' => 'perc',
            'hours' => 'óra',
            'days' => 'nap',
            'weeks' => 'hét',
        ];

        return $this->delay_value . ' ' . ($units[$this->delay_unit] ?? $this->delay_unit);
    }

    /**
     * Get trigger event info
     */
    public function getTriggerInfoAttribute(): ?array
    {
        return self::TRIGGER_EVENTS[$this->trigger_event] ?? null;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Newsletter::class, 'newsletter_template_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(NewsletterAutomationLog::class, 'automation_id');
    }

    /**
     * Scope for active automations
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for specific trigger
     */
    public function scopeForTrigger($query, string $trigger)
    {
        return $query->where('trigger_event', $trigger);
    }
}
