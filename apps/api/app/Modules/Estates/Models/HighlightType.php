<?php

namespace App\Modules\Estates\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class HighlightType extends Model
{
    protected $table = 'highlight_types';

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * Get all estates with this highlight type
     */
    public function estates(): BelongsToMany
    {
        return $this->belongsToMany(Estate::class, 'estate_highlights')
            ->withPivot([
                'featured_from',
                'featured_until',
                'featured_order',
                'featured_by',
                'featured_at',
            ])
            ->withTimestamps();
    }

    /**
     * Get active featured estates for this type
     */
    public function activeEstates(): BelongsToMany
    {
        return $this->estates()
            ->where('estates.status', 'approved')
            ->where(function ($query) {
                $query->whereNull('estate_highlights.featured_until')
                    ->orWhere('estate_highlights.featured_until', '>', now());
            })
            ->where(function ($query) {
                $query->whereNull('estate_highlights.featured_from')
                    ->orWhere('estate_highlights.featured_from', '<=', now());
            })
            ->orderBy('estate_highlights.featured_order', 'asc')
            ->orderBy('estate_highlights.featured_at', 'desc');
    }
}
