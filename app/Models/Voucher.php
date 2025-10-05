<?php

namespace App\Models;

use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Voucher extends CrudModel
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'code',
        'plan_id',
        'circle_id',
        'issued_by_operator_id',
        'status_key',
        'issued_at',
        'activated_at',
        'expires_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'activated_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function circle(): BelongsTo
    {
        return $this->belongsTo(Circle::class);
    }

    public function issuedByOperator(): BelongsTo
    {
        return $this->belongsTo(Operator::class, 'issued_by_operator_id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class, 'issued_by_operator_id');
    }

    public function session(): HasOne
    {
        return $this->hasOne(Session::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status_key', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status_key', 'expired');
    }

    public function scopeByCircle($query, string $circleId)
    {
        return $query->where('circle_id', $circleId);
    }
}
