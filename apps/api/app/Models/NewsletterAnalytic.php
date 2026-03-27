<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsletterAnalytic extends Model
{
    protected $fillable = [
        'newsletter_id',
        'user_id',
        'event_type',
        'link_url',
        'user_agent',
        'ip_address',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function newsletter(): BelongsTo
    {
        return $this->belongsTo(Newsletter::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Track a sent event
     */
    public static function trackSent(Newsletter $newsletter, User $user): self
    {
        return self::create([
            'newsletter_id' => $newsletter->id,
            'user_id' => $user->id,
            'event_type' => 'sent',
        ]);
    }

    /**
     * Track an opened event
     */
    public static function trackOpened(Newsletter $newsletter, User $user, ?string $userAgent = null, ?string $ipAddress = null): self
    {
        $analytic = self::create([
            'newsletter_id' => $newsletter->id,
            'user_id' => $user->id,
            'event_type' => 'opened',
            'user_agent' => $userAgent,
            'ip_address' => $ipAddress,
        ]);

        // Update newsletter opened count
        $newsletter->increment('opened_count');

        return $analytic;
    }

    /**
     * Track a clicked event
     */
    public static function trackClicked(Newsletter $newsletter, User $user, string $linkUrl, ?string $userAgent = null, ?string $ipAddress = null): self
    {
        $analytic = self::create([
            'newsletter_id' => $newsletter->id,
            'user_id' => $user->id,
            'event_type' => 'clicked',
            'link_url' => $linkUrl,
            'user_agent' => $userAgent,
            'ip_address' => $ipAddress,
        ]);

        // Update newsletter clicked count
        $newsletter->increment('clicked_count');

        return $analytic;
    }
}
