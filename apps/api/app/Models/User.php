<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Modules\Companies\Models\Company;
use App\Modules\Credits\Models\CreditTransaction;
use App\Modules\Credits\Models\EstateBoost;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'phone',
        'show_phone',
        'password',
        'registration_provider',
        'company_id',
        'credit_balance',
        'profile_picture_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'show_phone' => 'boolean',
            'credit_balance' => 'integer',
        ];
    }

    // Role check methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCompanyUser(): bool
    {
        return $this->role === 'company-user';
    }

    public function isRegularUser(): bool
    {
        return $this->role === 'user';
    }

    // Relationship with company
    public function company(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // Relationship with profile picture
    public function profilePicture(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Modules\Media\Models\Media::class, 'profile_picture_id');
    }

    // Relationship with newsletter preferences
    public function newsletterPreference(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(UserNewsletterPreference::class);
    }

    // Relationship with created newsletters
    public function createdNewsletters(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Newsletter::class, 'created_by');
    }

    // Relationship with newsletter analytics
    public function newsletterAnalytics(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(NewsletterAnalytic::class);
    }

    // Relationship with estates
    public function estates(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Modules\Estates\Models\Estate::class);
    }

    public function creditTransactions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CreditTransaction::class);
    }

    public function estateBoosts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EstateBoost::class);
    }
}
