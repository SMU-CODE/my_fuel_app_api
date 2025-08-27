<?php

namespace App\Http\Resources\Station;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StationDailyInfoResource extends JsonResource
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
            'fuel_type_id' => $this->fuel_type_id,
            'max_bookings' => $this->max_bookings,
            'shipped_amount' => $this->shipped_amount,
            'received_amount' => $this->received_amount,
            'info_date' => $this->info_date ? $this->info_date->format('Y-m-d') : null,
            'station_id' => $this->station_id,
            'status' => $this->status,
            'updated_at' => $this->updated_at,
            'remaining_amount' => $this->remaining_amount,
            'expected_shipment' => $this->expected_shipment,
            'notes' => $this->notes,

            // Flatten Station details directly
            'name' => $this->whenLoaded('station', fn() => $this->station->name),
            'location' => $this->whenLoaded('station', fn() => $this->station->location),
            'about' => $this->whenLoaded('station', fn() => $this->station->about),
            'image' => $this->whenLoaded('station', fn() => $this->station->image),
            'is_active' => $this->whenLoaded('station', fn() => $this->station->is_active),
            'created_at' => $this->whenLoaded('station', fn() => optional($this->station->created_at)->toDateTimeString()),
            'updated_at' => $this->whenLoaded('station', fn() => optional($this->station->updated_at)->toDateTimeString()),

            // FuelType details
            'fuel_type_name' => $this->whenLoaded('fuelType', fn() => $this->fuelType->name),
            'is_active_fuel' => $this->whenLoaded('fuelType', fn() => $this->fuelType->is_active),
            'price_per_liter' => $this->whenLoaded('fuelType', fn() => $this->fuelType->price_per_liter),
            'currency' => $this->whenLoaded('fuelType', fn() => $this->fuelType->currency),
        ];
    }
}
