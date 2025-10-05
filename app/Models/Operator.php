<?php

namespace App\Models;

use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Operator extends CrudModel
{
    use HasApiTokens, HasFactory, HasRoles, HasUuids;

    protected $guard_name = 'sanctum';

    protected $fillable = [
        'circle_id',
        'name',
        'phone',
        'email',
        'pin_hash',
        'status_key',
        'premium',
        'verified_key',
        'show_reviews_public',
    ];

    protected $casts = [
        'premium' => 'boolean',
        'show_reviews_public' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function circle(): BelongsTo
    {
        return $this->belongsTo(Circle::class);
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class, 'issued_by_operator_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function operatorReviews(): HasMany
    {
        return $this->hasMany(OperatorReview::class);
    }

    public function operatorPlanOverrides(): HasMany
    {
        return $this->hasMany(OperatorPlanOverride::class);
    }

    public function onboardingSubmissions(): HasMany
    {
        return $this->hasMany(OnboardingSubmission::class);
    }

    public function devices(): BelongsToMany
    {
        return $this->belongsToMany(Device::class, 'device_operator')
            ->withPivot(['assigned_at', 'unassigned_at'])
            ->withTimestamps();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status_key', 'active');
    }

    public function scopePremium($query)
    {
        return $query->where('premium', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('verified_key', 'approved');
    }

    public function scopeByCircle($query, string $circleId)
    {
        return $query->where('circle_id', $circleId);
    }
}
