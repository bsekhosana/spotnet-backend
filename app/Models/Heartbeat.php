<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Heartbeat extends CrudModel
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'battery_percent',
        'temperature_c',
        'net_type',
        'signal_dbm',
        'storage_free_mb',
        'app_version',
        'lat',
        'lng',
    ];

    protected $casts = [
        'battery_percent' => 'integer',
        'temperature_c' => 'integer',
        'signal_dbm' => 'integer',
        'storage_free_mb' => 'integer',
        'lat' => 'decimal:7',
        'lng' => 'decimal:7',
        'created_at' => 'datetime',
    ];

    // Relationships
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    // Scopes
    public function scopeByDevice($query, string $deviceId)
    {
        return $query->where('device_id', $deviceId);
    }

    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }
}
