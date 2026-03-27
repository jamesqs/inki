<?php

namespace App\Modules\Estates\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Project extends Model
{
    use SoftDeletes;

    protected $table = 'projects';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'location',
        'cover_image_path',
        'status',
        'created_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('order');
    }

    public function estates(): BelongsToMany
    {
        return $this->belongsToMany(Estate::class, 'project_estates')
            ->withPivot([
                'phase',
                'building',
                'floor',
                'order',
            ])
            ->withTimestamps()
            ->orderBy('project_estates.order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get estates grouped by phase
     */
    public function estatesByPhase()
    {
        return $this->estates()
            ->get()
            ->groupBy(fn($estate) => $estate->pivot->phase ?? 'Nincs fázis');
    }

    /**
     * Get estates grouped by building
     */
    public function estatesByBuilding()
    {
        return $this->estates()
            ->get()
            ->groupBy(fn($estate) => $estate->pivot->building ?? 'Nincs épület');
    }

    /**
     * Get estates grouped by floor
     */
    public function estatesByFloor()
    {
        return $this->estates()
            ->get()
            ->groupBy(fn($estate) => $estate->pivot->floor ?? 'Nincs szint');
    }

    /**
     * Scope for active projects
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for draft projects
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }
}
