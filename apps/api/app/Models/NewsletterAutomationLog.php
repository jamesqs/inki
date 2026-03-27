<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsletterAutomationLog extends Model
{
    protected $fillable = [
        'automation_id',
        'user_id',
        'trigger_event',
        'trigger_entity_id',
        'trigger_entity_type',
        'triggered_at',
        'scheduled_for',
        'sent_at',
        'status',
        'error_message',
    ];

    protected $casts = [
        'triggered_at' => 'datetime',
        'scheduled_for' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function automation(): BelongsTo
    {
        return $this->belongsTo(NewsletterAutomation::class, 'automation_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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

        $this->automation->increment('total_sent');
    }

    /**
     * Mark as failed
     */
    public function markAsFailed(string $error): void
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $error,
        ]);
    }

    /**
     * Mark as cancelled
     */
    public function cancel(): void
    {
        $this->update(['status' => 'cancelled']);
    }

    /**
     * Scope for pending logs ready to send
     */
    public function scopeReadyToSend($query)
    {
        return $query->where('status', 'pending')
            ->where('scheduled_for', '<=', now());
    }
}
