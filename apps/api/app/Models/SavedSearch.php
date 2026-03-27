<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedSearch extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'name',
        'filters',
        'ai_query',
        'ai_message',
        'properties_snapshot',
        'notifications_enabled',
        'last_notified_at',
    ];

    protected $casts = [
        'filters' => 'array',
        'properties_snapshot' => 'array',
        'notifications_enabled' => 'boolean',
        'last_notified_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
