<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CompanyInvitation extends Model
{
    protected $fillable = [
        'company_id',
        'invited_by',
        'email',
        'token',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public static function createForEmail(int $companyId, int $invitedBy, string $email): self
    {
        // Cancel any existing pending invitations for this email + company
        static::where('email', $email)
            ->where('company_id', $companyId)
            ->where('status', 'pending')
            ->update(['status' => 'expired']);

        return static::create([
            'company_id' => $companyId,
            'invited_by' => $invitedBy,
            'email' => $email,
            'token' => Str::random(64),
            'status' => 'pending',
            'expires_at' => now()->addDays(7),
        ]);
    }
}
