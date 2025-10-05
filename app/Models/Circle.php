<?php

namespace App\Models;

use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Circle extends CrudModel
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'description',
        'status_key',
        'premium_allowed',
    ];

    protected $casts = [
        'premium_allowed' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    public function operators(): HasMany
    {
        return $this->hasMany(Operator::class);
    }

    public function revenueProfiles(): HasMany
    {
        return $this->hasMany(RevenueProfile::class);
    }

    public function circleSettings(): HasMany
    {
        return $this->hasMany(CircleSetting::class);
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // Scopes
    public function activeRevenueProfile(): HasMany
    {
        return $this->revenueProfiles()->where('active', true);
    }
}
