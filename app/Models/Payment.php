<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends CrudModel
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'circle_id',
        'operator_id',
        'device_id',
        'voucher_id',
        'method_key',
        'amount_cents',
        'status_key',
        'ref',
        'receipt_path',
    ];

    protected $casts = [
        'amount_cents' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function circle(): BelongsTo
    {
        return $this->belongsTo(Circle::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status_key', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status_key', 'pending');
    }

    public function scopeByOperator($query, string $operatorId)
    {
        return $query->where('operator_id', $operatorId);
    }

    public function scopeByCircle($query, string $circleId)
    {
        return $query->where('circle_id', $circleId);
    }
}
