<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeviceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'imei' => $this->imei,
            'make' => $this->make,
            'model' => $this->model,
            'android_version' => $this->android_version,
            'sim_carrier' => $this->sim_carrier,
            'iccid' => $this->iccid,
            'msisdn' => $this->msisdn,
            'app_version' => $this->app_version,
            'max_concurrent' => $this->max_concurrent,
            'status_key' => $this->status_key,
            'last_heartbeat_at' => $this->last_heartbeat_at?->toISOString(),
            'meta' => $this->meta,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),

            // Relationships
            'device_type' => new DeviceTypeResource($this->whenLoaded('deviceType')),
            'circle' => new CircleResource($this->whenLoaded('circle')),
            'operators' => OperatorResource::collection($this->whenLoaded('operators')),
            'sessions' => SessionResource::collection($this->whenLoaded('sessions')),
        ];
    }
}
