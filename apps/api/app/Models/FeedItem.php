<?php

namespace App\Models;

use App\Modules\Estates\Models\Estate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedItem extends Model
{
    protected $fillable = [
        'company_id',
        'user_id',
        'type',
        'body',
        'estate_id',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function estate(): BelongsTo
    {
        return $this->belongsTo(Estate::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(FeedComment::class);
    }

    /**
     * Create an automatic feed event for a company.
     */
    public static function createEvent(string $type, int $companyId, int $userId, ?int $estateId = null, ?array $metadata = null): self
    {
        return static::create([
            'company_id' => $companyId,
            'user_id' => $userId,
            'type' => $type,
            'estate_id' => $estateId,
            'metadata' => $metadata,
        ]);
    }
}
