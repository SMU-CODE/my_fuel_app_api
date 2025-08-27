<?php

namespace App\Http\Resources\Vehicle;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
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
            'qr_code' => $this->qr_code,
            'owner_name' => $this->owner_name,
            'type' => $this->type,
            'fuel_type_id' => $this->fuel_type_id,
            'engine_number' => $this->engine_number,
            'plate_number' => $this->plate_number,
            'last_refuel_date' => $this->last_refuel_date ? $this->last_refuel_date->toDateTimeString() : null,
            'is_active' => $this->is_active,
            'owner_phone' => $this->owner_phone,
            'model_year' => $this->model_year,
            'color' => $this->color,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // TODO: Consider including fuelType details if eager loaded, using a nested resource.
        ];
    }
}
