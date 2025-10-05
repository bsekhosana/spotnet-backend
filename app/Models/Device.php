<?php

namespace App\Models;

use App\Abstracts\CrudModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends CrudModel
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'circle_id',
        'device_type_id',
        'imei',
        'make',
        'model',
        'android_version',
        'sim_carrier',
        'iccid',
        'msisdn',
        'app_version',
        'max_concurrent',
        'status_key',
        'last_heartbeat_at',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'max_concurrent' => 'integer',
        'last_heartbeat_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function circle(): BelongsTo
    {
        return $this->belongsTo(Circle::class);
    }

    public function deviceType(): BelongsTo
    {
        return $this->belongsTo(DeviceType::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    public function heartbeats(): HasMany
    {
        return $this->hasMany(Heartbeat::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function operators(): BelongsToMany
    {
        return $this->belongsToMany(Operator::class, 'device_operator')
            ->withPivot(['assigned_at', 'unassigned_at'])
            ->withTimestamps();
    }

    // Scopes
    public function activeOperator(): BelongsToMany
    {
        return $this->operators()->whereNull('device_operator.unassigned_at');
    }

    public function latestHeartbeat(): HasMany
    {
        return $this->heartbeats()->latest();
    }
}
