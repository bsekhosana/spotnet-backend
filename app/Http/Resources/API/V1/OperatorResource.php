<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OperatorResource extends JsonResource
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
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'status_key' => $this->status_key,
            'premium' => $this->premium,
            'verified_key' => $this->verified_key,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),

            // Relationships
            'circle' => new CircleResource($this->whenLoaded('circle')),
            'roles' => $this->whenLoaded('roles', fn() => $this->getRoleNames()),
            'devices' => DeviceResource::collection($this->whenLoaded('devices')),
        ];
    }
}
