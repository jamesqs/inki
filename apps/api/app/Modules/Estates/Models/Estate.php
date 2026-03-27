<?php

namespace App\Modules\Estates\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Modules\Categories\Models\Category;
use App\Modules\Attributes\Models\Attribute;
use App\Modules\Locations\Models\Location;
use App\Modules\Estates\Traits\GeneratesSlug;
use App\Models\User;
use App\Modules\Credits\Models\EstateBoost;
//use App\Modules\Estates\Models\EstateAttributeValue;

/**
 * @method static paginate()
 * @method static create(mixed $validated)
 */

class Estate extends Model
{
    use HasFactory, SoftDeletes, GeneratesSlug;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'price',
        'price_type',
        'currency',
        'listing_type',
        'is_new_building',
        'status',
        'rejection_reason',
        'submitted_at',
        'reviewed_at',
        'published_at',
        'reviewed_by',
        'location_id',
        'district_id',
        'category_id',
        'subcategory_id',
        'accepted',
        'sold',
        'published',
        'address',
        'zip',
        'address_data',
        'custom_attributes',
        'owner_data',
        'photos',
        'flagged_photos',
        'views',
        'floor_plan_data',
        'youtube_url',
        'is_featured',
        'featured_from',
        'featured_until',
        'featured_order',
        'featured_by',
        'featured_at',
        'ai_meta',
        'admin_review_status',
        'admin_review_notes',
        'admin_reviewed_at',
        'admin_reviewed_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'custom_attributes' => 'array',
        'owner_data' => 'array',
        'address_data' => 'array',
        'photos' => 'array',
        'flagged_photos' => 'array',
        'floor_plan_data' => 'array',
        'ai_meta' => 'array',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'published_at' => 'datetime',
        'admin_reviewed_at' => 'datetime',
        'price' => 'decimal:2',
        'views' => 'integer',
        'is_new_building' => 'boolean',
        'is_featured' => 'boolean',
        'featured_from' => 'datetime',
        'featured_until' => 'datetime',
        'featured_at' => 'datetime',
    ];

    /**
     * Append formatted price to API responses
     */
    protected $appends = ['formatted_price'];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Modules\Categories\Models\Subcategory::class);
    }

    public function location(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get formatted price with currency
     */
    public function getFormattedPriceAttribute(): string
    {
        if ($this->price === null) {
            return '0 ' . ($this->currency ?? 'HUF');
        }
        return number_format($this->price, 0, ',', ' ') . ' ' . ($this->currency ?? 'HUF');
    }

    /**
     * Get the user who reviewed this estate
     */
    public function reviewer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Scope for approved estates (visible to public)
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for published estates (legacy - redirects to approved)
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for draft estates
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope for pending review estates
     */
    public function scopePendingReview($query)
    {
        return $query->where('status', 'pending_review');
    }

    /**
     * Scope for rejected estates
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Check if estate can be edited
     */
    public function canBeEdited(): bool
    {
        return in_array($this->status, ['draft', 'rejected']);
    }

    /**
     * Check if description was AI generated
     */
    public function isDescriptionAiGenerated(): bool
    {
        return $this->ai_meta['is_description_ai_generated'] ?? false;
    }

    /**
     * Check if title was AI generated
     */
    public function isTitleAiGenerated(): bool
    {
        return $this->ai_meta['is_title_ai_generated'] ?? false;
    }

    /**
     * Scope for filtering estates with AI-generated descriptions
     */
    public function scopeWithAiDescription($query)
    {
        return $query->whereRaw("JSON_EXTRACT(ai_meta, '$.is_description_ai_generated') = true");
    }

    /**
     * Scope for filtering estates with AI-generated titles
     */
    public function scopeWithAiTitle($query)
    {
        return $query->whereRaw("JSON_EXTRACT(ai_meta, '$.is_title_ai_generated') = true");
    }

    /**
     * Check if estate can be submitted for review
     */
    public function canBeSubmitted(): bool
    {
        return $this->status === 'draft' && $this->isComplete();
    }

    /**
     * Check if estate has all required fields for submission
     */
    public function isComplete(): bool
    {
        // Check required fields
        $requiredFields = [
            'name',
            'description',
            'price',
            'listing_type',
            'location_id',
            'category_id',
        ];

        foreach ($requiredFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }

        // Check if has at least one photo
        if (empty($this->photos) || count($this->photos) === 0) {
            return false;
        }

        // Check if description is long enough
        if (strlen($this->description) < 50) {
            return false;
        }

        return true;
    }

    /**
     * Submit estate for admin review
     */
    public function submitForReview(): bool
    {
        if (!$this->canBeSubmitted()) {
            return false;
        }

        $this->status = 'approved'; // Automatically approve (no manual review needed)
        $this->submitted_at = now();
        $this->published_at = now(); // Set published date when automatically approved
        $this->rejection_reason = null;

        return $this->save();
    }

    /**
     * Cancel review submission
     */
    public function cancelReview(): bool
    {
        if ($this->status !== 'pending_review') {
            return false;
        }

        $this->status = 'draft';
        $this->submitted_at = null;

        return $this->save();
    }

    /**
     * Approve estate
     */
    public function approve($reviewerId): bool
    {
        if ($this->status !== 'pending_review') {
            return false;
        }

        $this->status = 'approved';
        $this->reviewed_at = now();
        $this->published_at = now();
        $this->reviewed_by = $reviewerId;
        $this->rejection_reason = null;

        $saved = $this->save();

        if ($saved && $this->user && $this->user->company_id) {
            \App\Models\FeedItem::createEvent('estate_approved', $this->user->company_id, $this->user_id, $this->id);
        }

        return $saved;
    }

    /**
     * Reject estate with reason
     */
    public function reject($reviewerId, $reason): bool
    {
        if ($this->status !== 'pending_review') {
            return false;
        }

        $this->status = 'rejected';
        $this->reviewed_at = now();
        $this->reviewed_by = $reviewerId;
        $this->rejection_reason = $reason;

        $saved = $this->save();

        if ($saved && $this->user && $this->user->company_id) {
            \App\Models\FeedItem::createEvent('estate_rejected', $this->user->company_id, $this->user_id, $this->id);
        }

        return $saved;
    }

    /**
     * Scope for user's estates
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function attributeValues(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EstateAttributeValue::class);
    }

    // Helper method to get custom attribute value
    public function getCustomAttributeValue($attributeName)
    {
        $attribute = Attribute::where('name', $attributeName)->first();

        if (!$attribute) {
            return null;
        }

        $value = $this->attributeValues()
            ->where('attribute_id', $attribute->id)
            ->first();

        return $value ? $value->value : null;
    }

    // Helper method to set custom attribute value
    public function setCustomAttributeValue($attributeName, $value): void
    {
        $attribute = Attribute::where('name', $attributeName)->first();

        if (!$attribute) {
            return;
        }

        $this->attributeValues()->updateOrCreate(
            ['attribute_id' => $attribute->id],
            ['value' => $value]
        );

        // Also update the JSON column for faster searches
        $customAttributes = $this->custom_attributes ?: [];
        $customAttributes[$attributeName] = $value;
        $this->custom_attributes = $customAttributes;
        $this->save();
    }

    /**
     * Get the removal statistic for this estate.
     */
    public function removalStatistic(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(EstateRemovalStatistic::class);
    }

    /**
     * Get the user who set this estate as featured
     */
    public function featuredBy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'featured_by');
    }

    /**
     * Get all highlight types for this estate
     */
    public function highlightTypes(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(HighlightType::class, 'estate_highlights')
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
     * Get active highlight types for this estate
     */
    public function activeHighlightTypes(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->highlightTypes()
            ->where(function ($query) {
                $query->whereNull('estate_highlights.featured_until')
                    ->orWhere('estate_highlights.featured_until', '>', now());
            })
            ->where(function ($query) {
                $query->whereNull('estate_highlights.featured_from')
                    ->orWhere('estate_highlights.featured_from', '<=', now());
            });
    }

    /**
     * Get all revision history for this estate
     */
    public function revisions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EstateRevision::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get all projects this estate belongs to
     */
    public function projects(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_estates')
            ->withPivot([
                'phase',
                'building',
                'floor',
                'order',
            ])
            ->withTimestamps()
            ->orderBy('project_estates.order');
    }

    /**
     * Check if estate has a specific highlight type
     */
    public function hasHighlightType(string $slug): bool
    {
        return $this->activeHighlightTypes()
            ->where('highlight_types.slug', $slug)
            ->exists();
    }

    /**
     * Scope for estates with specific highlight type
     */
    public function scopeWithHighlightType($query, string $slug)
    {
        return $query->whereHas('activeHighlightTypes', function ($q) use ($slug) {
            $q->where('highlight_types.slug', $slug);
        });
    }

    /**
     * Scope for homepage featured estates (using new system)
     */
    public function scopeHomepageFeatured($query)
    {
        return $query->withHighlightType('homepage')
            ->where('status', 'approved')
            ->orderBy('featured_order', 'asc');
    }

    /**
     * Scope for central featured estates
     */
    public function scopeCentralFeatured($query)
    {
        return $query->withHighlightType('central')
            ->where('status', 'approved')
            ->orderBy('featured_order', 'asc');
    }

    /**
     * Scope for featured estates (active and non-expired)
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
            ->where(function ($q) {
                $q->whereNull('featured_until')
                  ->orWhere('featured_until', '>', now());
            });
    }

    /**
     * Scope for active featured estates (approved, featured, not expired, within date range)
     */
    public function scopeActiveFeatured($query)
    {
        return $query->featured()
            ->where('status', 'approved')
            ->where(function ($q) {
                $q->whereNull('featured_from')
                  ->orWhere('featured_from', '<=', now());
            })
            ->orderBy('featured_order', 'asc')
            ->orderBy('featured_at', 'desc');
    }

    public function boosts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EstateBoost::class);
    }

    public function activeBoost(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(EstateBoost::class)->where('status', 'active');
    }

    public function scopeBoosted($query)
    {
        return $query->whereHas('activeBoost')
            ->withMax('boosts as boost_bid', 'daily_bid')
            ->orderByDesc('boost_bid');
    }
}
