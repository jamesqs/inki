<?php

namespace App\Modules\Credits\Models;

use App\Models\User;
use App\Modules\Estates\Models\Estate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstateBoost extends Model
{
    protected $fillable = [
        'estate_id',
        'user_id',
        'daily_bid',
        'starts_at',
        'ends_at',
        'status',
    ];

    protected $casts = [
        'daily_bid' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function estate(): BelongsTo
    {
        return $this->belongsTo(Estate::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('status', 'scheduled');
    }
}
