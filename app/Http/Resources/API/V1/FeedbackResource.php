<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeedbackResource extends JsonResource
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
            'rating' => $this->rating,
            'message' => $this->message,
            'contact_phone' => $this->contact_phone,
            'private_to_admin' => $this->private_to_admin,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),

            // Relationships
            'session' => new SessionResource($this->whenLoaded('session')),
            'category' => new FeedbackCategoryResource($this->whenLoaded('category')),
        ];
    }
}
