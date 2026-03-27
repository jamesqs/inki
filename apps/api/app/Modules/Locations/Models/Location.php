<?php

namespace App\Modules\Locations\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @method static paginate()
 * @method static create(mixed $validated)
 */

class Location extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'importance',
        'county_id',
        'type',
        'lat',
        'lng',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // Define your attribute casts here
    ];

    /**
     * Get the zip codes for the location.
     */
    public function zipCodes()
    {
        return $this->hasMany(ZipCode::class);
    }

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }
}
