<?php

namespace App\Http\Resources\System;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Auth\UserResource; // Import UserResource for user relationship

class AuditLogResource extends JsonResource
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
            'user_id' => $this->user_id,
            // Load user details if available, using UserResource
            'user' => new UserResource($this->whenLoaded('user')),
            'event' => $this->event,
            'entity' => $this->entity,
            'entity_id' => $this->entity_id,
            // Ensure old_values and new_values are arrays, even if null in DB
            'old_values' => $this->old_values ?? (object)[], // Return empty object if null
            'new_values' => $this->new_values ?? (object)[], // Return empty object if null
            'ip_address' => $this->ip_address,
            'user_agent' => $this->user_agent,
            'created_at' => $this->created_at->toDateTimeString(),
            // TODO: Add any additional computed properties or conditional fields as needed
        ];
    }
}
