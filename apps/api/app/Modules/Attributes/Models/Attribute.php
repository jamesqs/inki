<?php

namespace App\Modules\Attributes\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Categories\Models\Category;

/**
 * @method static paginate()
 * @method static create(mixed $validated)
 */

class Attribute extends Model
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
        'description',
        'type',
        'options',
        'conditional_fields_true',
        'conditional_fields_false',
        'conditional_fields_map',
        'is_required',
        'is_searchable',
        'unit'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'options' => 'array',
        'conditional_fields_true' => 'array',
        'conditional_fields_false' => 'array',
        'conditional_fields_map' => 'array',
        'is_required' => 'boolean',
        'is_searchable' => 'boolean'
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class)
            ->withPivot('required', 'order')
            ->withTimestamps();
    }

    public function subcategories()
    {
        return $this->belongsToMany(\App\Modules\Categories\Models\Subcategory::class)
            ->withPivot('required', 'order', 'group', 'listing_type')
            ->withTimestamps();
    }

    public function values(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EstateAttributeValue::class);
    }

}
