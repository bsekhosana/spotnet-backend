<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;

class SystemSetting extends CrudModel
{
    use HasFactory;

    protected $fillable = [
        'group',
        'key',
        'value',
        'editable',
    ];

    protected $casts = [
        'value' => 'array',
        'editable' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Scopes
    public function scopeByGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    public function scopeEditable($query)
    {
        return $query->where('editable', true);
    }
}
