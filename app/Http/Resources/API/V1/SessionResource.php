<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SessionResource extends JsonResource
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
            'client_mac_suffix' => $this->client_mac_suffix,
            'client_name' => $this->client_name,
            'started_at' => $this->started_at->toISOString(),
            'ends_at' => $this->ends_at->toISOString(),
            'ended_at' => $this->ended_at?->toISOString(),
            'end_reason_key' => $this->end_reason_key,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),

            // Relationships
            'voucher' => new VoucherResource($this->whenLoaded('voucher')),
            'device' => new DeviceResource($this->whenLoaded('device')),
            'feedback' => new FeedbackResource($this->whenLoaded('feedback')),
        ];
    }
}
