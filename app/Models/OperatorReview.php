<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperatorReview extends CrudModel
{
    use HasFactory;

    protected $fillable = [
        'operator_id',
        'feedback_id',
        'rating',
        'review_text',
        'is_public',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_public' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class);
    }

    public function feedback(): BelongsTo
    {
        return $this->belongsTo(Feedback::class);
    }

    // Scopes
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopePrivate($query)
    {
        return $query->where('is_public', false);
    }

    public function scopeByRating($query, int $rating)
    {
        return $query->where('rating', $rating);
    }

    public function scopeByOperator($query, string $operatorId)
    {
        return $query->where('operator_id', $operatorId);
    }
}
