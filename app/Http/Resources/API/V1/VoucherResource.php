<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VoucherResource extends JsonResource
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
            'code' => $this->code,
            'status_key' => $this->status_key,
            'issued_at' => $this->issued_at->toISOString(),
            'activated_at' => $this->activated_at?->toISOString(),
            'expires_at' => $this->expires_at?->toISOString(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),

            // Relationships
            'plan' => new PlanResource($this->whenLoaded('plan')),
            'circle' => new CircleResource($this->whenLoaded('circle')),
            'issued_by_operator' => new OperatorResource($this->whenLoaded('issuedByOperator')),
            'sessions' => SessionResource::collection($this->whenLoaded('sessions')),
        ];
    }
}
