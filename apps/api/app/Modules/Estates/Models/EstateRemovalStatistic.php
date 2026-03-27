<?php

namespace App\Modules\Estates\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Modules\Categories\Models\Category;
use App\Modules\Locations\Models\Location;

class EstateRemovalStatistic extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'estate_id',
        'user_id',
        'original_price',
        'listing_type',
        'category_id',
        'location_id',
        'removal_reason',
        'final_price',
        'notes',
        'price_difference',
        'price_change_percentage',
        'days_listed',
        'removed_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'original_price' => 'decimal:2',
        'final_price' => 'decimal:2',
        'price_difference' => 'decimal:2',
        'price_change_percentage' => 'decimal:2',
        'days_listed' => 'integer',
        'removed_at' => 'datetime'
    ];

    /**
     * Get the estate that was removed.
     */
    public function estate(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Estate::class);
    }

    /**
     * Get the user who removed the estate.
     */
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of the removed estate.
     */
    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the location of the removed estate.
     */
    public function location(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
