<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomepageBlock extends Model
{
    protected $table = 'homepage_blocks';

    protected $fillable = [
        'blocks',
        'status',
        'updated_by',
        'published_at',
    ];

    protected $casts = [
        'blocks' => 'array',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the currently published configuration
     */
    public static function getPublished()
    {
        return self::where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->first();
    }

    /**
     * Get the latest draft
     */
    public static function getLatest()
    {
        return self::orderBy('updated_at', 'desc')->first();
    }

    /**
     * Publish the current configuration
     */
    public function publish(): bool
    {
        $this->status = 'published';
        $this->published_at = now();
        return $this->save();
    }

    /**
     * Get visible blocks only
     */
    public function getVisibleBlocks(): array
    {
        $blocks = $this->blocks;
        return array_filter($blocks, fn($block) => $block['visible'] ?? true);
    }

    /**
     * Sort blocks by order
     */
    public function getSortedBlocks(): array
    {
        $blocks = $this->blocks;
        usort($blocks, fn($a, $b) => ($a['order'] ?? 0) - ($b['order'] ?? 0));
        return $blocks;
    }
}
