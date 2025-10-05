<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OnboardingSubmission extends CrudModel
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'operator_id',
        'selfie_path',
        'sim_proof_path',
        'data_contract_path',
        'status_key',
        'review_notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status_key', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status_key', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status_key', 'rejected');
    }

    public function scopeByOperator($query, string $operatorId)
    {
        return $query->where('operator_id', $operatorId);
    }
}
