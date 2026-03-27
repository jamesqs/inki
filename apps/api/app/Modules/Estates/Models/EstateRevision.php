<?php

namespace App\Modules\Estates\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstateRevision extends Model
{
    protected $fillable = [
        'estate_id',
        'user_id',
        'revision_type',
        'old_data',
        'new_data',
        'changes',
        'notes',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
        'changes' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the estate that this revision belongs to
     */
    public function estate(): BelongsTo
    {
        return $this->belongsTo(Estate::class);
    }

    /**
     * Get the user who made this revision
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Create a revision from estate changes
     */
    public static function createRevision(
        Estate $estate,
        array $oldData,
        array $newData,
        string $type = 'updated',
        ?string $notes = null,
        ?int $userId = null
    ): self {
        $changes = self::calculateChanges($oldData, $newData);

        return self::create([
            'estate_id' => $estate->id,
            'user_id' => $userId ?? auth()->id(),
            'revision_type' => $type,
            'old_data' => $oldData,
            'new_data' => $newData,
            'changes' => $changes,
            'notes' => $notes,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Calculate the differences between old and new data
     */
    protected static function calculateChanges(array $oldData, array $newData): array
    {
        $changes = [];

        // Find all keys in both old and new data
        $allKeys = array_unique(array_merge(array_keys($oldData), array_keys($newData)));

        foreach ($allKeys as $key) {
            $oldValue = $oldData[$key] ?? null;
            $newValue = $newData[$key] ?? null;

            // Skip if values are the same
            if ($oldValue === $newValue) {
                continue;
            }

            // For arrays (like photos, custom_attributes), do a deeper comparison
            if (is_array($oldValue) || is_array($newValue)) {
                if (json_encode($oldValue) !== json_encode($newValue)) {
                    $changes[$key] = [
                        'old' => $oldValue,
                        'new' => $newValue,
                    ];
                }
            } else {
                $changes[$key] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        return $changes;
    }

    /**
     * Get a human-readable summary of changes
     */
    public function getChangesSummary(): array
    {
        $summary = [];

        foreach ($this->changes as $field => $change) {
            $summary[] = [
                'field' => $field,
                'old_value' => $change['old'],
                'new_value' => $change['new'],
                'label' => $this->getFieldLabel($field),
            ];
        }

        return $summary;
    }

    /**
     * Get a human-readable label for a field
     */
    protected function getFieldLabel(string $field): string
    {
        $labels = [
            'name' => 'Név',
            'title' => 'Cím',
            'description' => 'Leírás',
            'price' => 'Ár',
            'price_type' => 'Ár típusa',
            'currency' => 'Valuta',
            'status' => 'Státusz',
            'listing_type' => 'Hirdetés típusa',
            'category_id' => 'Kategória',
            'subcategory_id' => 'Alkategória',
            'location_id' => 'Helyszín',
            'address' => 'Cím',
            'address_data' => 'Cím adatok',
            'photos' => 'Képek',
            'custom_attributes' => 'Tulajdonságok',
            'floor_plan_data' => 'Alaprajz',
            'youtube_url' => 'YouTube URL',
        ];

        return $labels[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }
}
