<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalyticsEvent extends Model
{
    protected $fillable = [
        'event_type',
        'estate_id',
        'user_id',
        'metadata',
        'session_id',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the estate associated with this event
     */
    public function estate(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Estates\Models\Estate::class, 'estate_id');
    }

    /**
     * Get the user associated with this event
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
