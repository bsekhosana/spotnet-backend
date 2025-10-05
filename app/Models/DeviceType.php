<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeviceType extends CrudModel
{
    use HasFactory;

    protected $fillable = [
        'code',
        'label',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }
}
