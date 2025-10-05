<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperatorPlanOverride extends CrudModel
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'operator_id',
        'plan_id',
        'markup_percent',
        'active',
    ];

    protected $casts = [
        'markup_percent' => 'integer',
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByOperator($query, string $operatorId)
    {
        return $query->where('operator_id', $operatorId);
    }

    public function scopeByPlan($query, string $planId)
    {
        return $query->where('plan_id', $planId);
    }
}
