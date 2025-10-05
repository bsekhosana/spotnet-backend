<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanResource extends JsonResource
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
            'minutes' => $this->minutes,
            'price_cents' => $this->price_cents,
            'price_formatted' => '$' . number_format($this->price_cents / 100, 2),
            'scope' => $this->scope,
            'speed_limit_kbps' => $this->speed_limit_kbps,
            'active' => $this->active,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
