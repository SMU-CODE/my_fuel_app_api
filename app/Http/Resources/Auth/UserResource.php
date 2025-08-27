<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'image' => $this->image,
            'name' => $this->name,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at ? $this->created_at->toDateTimeString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateTimeString() : null,
            'last_login' => $this->last_login ? $this->last_login->toDateTimeString() : null,
            // TODO: Consider including role or station details if eager loaded, using a nested resource.
            // TODO: Ensure sensitive fields like 'password', 'otp_code', 'token' are NOT exposed.
        ];
    }
}
