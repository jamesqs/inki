<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyConversation extends Model
{
    protected $fillable = [
        'company_id',
        'is_group',
        'name',
        'last_message',
        'last_message_at',
    ];

    protected $casts = [
        'is_group' => 'boolean',
        'last_message_at' => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'company_conversation_participants', 'conversation_id')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(CompanyMessage::class, 'conversation_id');
    }

    /**
     * Find or create a 1-on-1 conversation between two users.
     */
    public static function findOrCreateDirect(int $companyId, int $userId1, int $userId2): self
    {
        // Find existing conversation where both users are participants and it's not a group
        $conversation = static::where('company_id', $companyId)
            ->where('is_group', false)
            ->whereHas('participants', fn ($q) => $q->where('user_id', $userId1))
            ->whereHas('participants', fn ($q) => $q->where('user_id', $userId2))
            ->first();

        if ($conversation) {
            return $conversation;
        }

        $conversation = static::create([
            'company_id' => $companyId,
            'is_group' => false,
        ]);

        $conversation->participants()->attach([$userId1, $userId2]);

        return $conversation;
    }
}
