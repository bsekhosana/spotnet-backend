<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CircleSetting extends CrudModel
{
    use HasFactory;

    protected $fillable = [
        'circle_id',
        'key',
        'value',
    ];

    protected $casts = [
        'value' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function circle(): BelongsTo
    {
        return $this->belongsTo(Circle::class);
    }

    // Scopes
    public function scopeByCircle($query, string $circleId)
    {
        return $query->where('circle_id', $circleId);
    }

    public function scopeByKey($query, string $key)
    {
        return $query->where('key', $key);
    }
}
