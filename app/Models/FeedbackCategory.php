<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedbackCategory extends CrudModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'active',
        'sort_order',
    ];

    protected $casts = [
        'active' => 'boolean',
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class, 'category_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
