<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;

class BlacklistedClient extends CrudModel
{
    use HasFactory;

    protected $fillable = [
        'client_mac_suffix',
        'reason',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByMacSuffix($query, string $macSuffix)
    {
        return $query->where('client_mac_suffix', $macSuffix);
    }
}
