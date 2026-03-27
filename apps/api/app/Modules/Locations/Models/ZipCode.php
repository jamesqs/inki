<?php

namespace App\Modules\Locations\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZipCode extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'zip_code',
        'location_id',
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
     * Get the location that owns the zip code.
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Find location by zip code.
     *
     * @param string $zipCode
     * @return Location|null
     */
    public static function findLocationByZipCode(string $zipCode): ?Location
    {
        $zipCodeRecord = self::where('zip_code', $zipCode)->first();

        if (!$zipCodeRecord) {
            return null;
        }

        return $zipCodeRecord->location;
    }

    /**
     * Find all locations by zip code.
     *
     * @param string $zipCode
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function findAllLocationsByZipCode(string $zipCode): \Illuminate\Database\Eloquent\Collection
    {
        $zipCodeRecords = self::where('zip_code', $zipCode)->with('location')->get();

        return $zipCodeRecords->map(fn($record) => $record->location)->filter()->unique('id')->values();
    }
}
