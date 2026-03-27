<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'actor_id',
        'type',
        'title',
        'body',
        'data',
        'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public static function send(
        int $userId,
        string $type,
        string $title,
        ?string $body = null,
        ?int $actorId = null,
        ?array $data = null,
    ): self {
        return self::create([
            'user_id' => $userId,
            'actor_id' => $actorId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
        ]);
    }

    public static function sendToCompany(
        int $companyId,
        string $type,
        string $title,
        ?string $body = null,
        ?int $actorId = null,
        ?array $data = null,
        ?int $excludeUserId = null,
    ): void {
        $userIds = User::where('company_id', $companyId)
            ->when($excludeUserId, fn ($q) => $q->where('id', '!=', $excludeUserId))
            ->pluck('id');

        foreach ($userIds as $uid) {
            self::send($uid, $type, $title, $body, $actorId, $data);
        }
    }
}
