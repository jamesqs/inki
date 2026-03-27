<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Newsletter extends Model
{
    protected $fillable = [
        'title',
        'subject',
        'content',
        'type',
        'status',
        'scheduled_at',
        'sent_at',
        'created_by',
        'recipient_filters',
        'recipients_count',
        'sent_count',
        'failed_count',
        'opened_count',
        'clicked_count',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'recipient_filters' => 'array',
        'recipients_count' => 'integer',
        'sent_count' => 'integer',
        'failed_count' => 'integer',
        'opened_count' => 'integer',
        'clicked_count' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(NewsletterAnalytic::class);
    }

    /**
     * Calculate open rate percentage
     */
    public function getOpenRateAttribute(): float
    {
        return $this->sent_count > 0
            ? round(($this->opened_count / $this->sent_count) * 100, 2)
            : 0;
    }

    /**
     * Calculate click rate percentage
     */
    public function getClickRateAttribute(): float
    {
        return $this->sent_count > 0
            ? round(($this->clicked_count / $this->sent_count) * 100, 2)
            : 0;
    }

    /**
     * Calculate click-through rate (clicks from opens)
     */
    public function getClickThroughRateAttribute(): float
    {
        return $this->opened_count > 0
            ? round(($this->clicked_count / $this->opened_count) * 100, 2)
            : 0;
    }

    /**
     * Check if newsletter can be edited
     */
    public function canBeEdited(): bool
    {
        return in_array($this->status, ['draft', 'scheduled']);
    }

    /**
     * Check if newsletter can be sent
     */
    public function canBeSent(): bool
    {
        return in_array($this->status, ['draft', 'scheduled']);
    }

    /**
     * Mark as sending
     */
    public function markAsSending(): void
    {
        $this->update(['status' => 'sending']);
    }

    /**
     * Mark as sent
     */
    public function markAsSent(): void
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    /**
     * Mark as failed
     */
    public function markAsFailed(): void
    {
        $this->update(['status' => 'failed']);
    }

    /**
     * Increment sent count
     */
    public function incrementSentCount(int $count = 1): void
    {
        $this->increment('sent_count', $count);
    }

    /**
     * Increment failed count
     */
    public function incrementFailedCount(int $count = 1): void
    {
        $this->increment('failed_count', $count);
    }
}
