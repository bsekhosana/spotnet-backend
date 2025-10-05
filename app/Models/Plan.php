<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends CrudModel
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'minutes',
        'price_cents',
        'scope',
        'speed_limit_kbps',
        'active',
    ];

    protected $casts = [
        'minutes' => 'integer',
        'price_cents' => 'integer',
        'speed_limit_kbps' => 'integer',
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class);
    }

    public function operatorPlanOverrides(): HasMany
    {
        return $this->hasMany(OperatorPlanOverride::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByScope($query, string $scope)
    {
        return $query->where('scope', $scope);
    }
}
