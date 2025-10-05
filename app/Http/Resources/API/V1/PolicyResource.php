<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PolicyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'max_concurrent' => $this->max_concurrent,
            'heartbeat_interval_seconds' => $this->heartbeat_interval_seconds,
            'session_grace_window_seconds' => $this->session_grace_window_seconds,
            'blacklisted_clients' => $this->blacklisted_clients,
            'plan_scopes_allowed' => $this->plan_scopes_allowed,
            'show_operator_reviews_public' => $this->show_operator_reviews_public,
            'revenue_model' => $this->revenue_model,
            'device_settings' => $this->device_settings,
            'circle_settings' => $this->circle_settings,
        ];
    }
}
