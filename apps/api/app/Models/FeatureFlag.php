<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class FeatureFlag extends Model
{
    protected $fillable = [
        'key',
        'label',
        'description',
        'enabled',
        'group',
        'sort_order',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope to only enabled flags.
     */
    public function scopeEnabled($query)
    {
        return $query->where('enabled', true);
    }

    /**
     * Check if a feature flag is enabled (cached for 5 minutes).
     */
    public static function isEnabled(string $key): bool
    {
        return Cache::remember("feature_flag:{$key}", 300, function () use ($key) {
            $flag = static::where('key', $key)->first();

            return $flag ? $flag->enabled : false;
        });
    }
}
