<?php

namespace App\Modules\Estates\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class EstateHighlight extends Model
{
    protected $table = 'estate_highlights';

    protected $fillable = [
        'estate_id',
        'highlight_type_id',
        'featured_from',
        'featured_until',
        'featured_order',
        'featured_by',
        'featured_at',
    ];

    protected $casts = [
        'featured_from' => 'datetime',
        'featured_until' => 'datetime',
        'featured_at' => 'datetime',
    ];

    public function estate(): BelongsTo
    {
        return $this->belongsTo(Estate::class);
    }

    public function highlightType(): BelongsTo
    {
        return $this->belongsTo(HighlightType::class);
    }

    public function featuredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'featured_by');
    }

    /**
     * Check if this highlight is currently active
     */
    public function isActive(): bool
    {
        $now = now();

        $afterStart = is_null($this->featured_from) || $this->featured_from <= $now;
        $beforeEnd = is_null($this->featured_until) || $this->featured_until > $now;

        return $afterStart && $beforeEnd;
    }
}
