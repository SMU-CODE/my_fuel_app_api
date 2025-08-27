<?php

namespace App\Http\Resources\Refueling; // Namespace changed

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RefuelingResource extends JsonResource
{
    /** Transform resource to array. */
    public function toArray(Request $request): array
    {
        return [
            'booking_id' => $this->id,
            'refueled_at' => $this->completion_date ? $this->completion_date->toDateTimeString() : $this->booked_at->toDateTimeString(),
            'status' => $this->status,
            'fuel_amount' => (float) $this->fuel_amount,
            'total_price' => (float) $this->total_price,
            'payment_method' => $this->payment_method,
            'notes' => $this->notes,

            'station_worker_id' => $this->whenLoaded('user', fn() => $this->user->id),
            'station_worker_name' => $this->whenLoaded('user', fn() => $this->user->name),

            'vehicle_qr_code' => $this->vehicle_qr_code,
            'vehicle_owner_name' => $this->whenLoaded('vehicle', fn () => $this->vehicle->owner_name),
            'vehicle_plate_number' => $this->whenLoaded('vehicle', fn () => $this->vehicle->plate_number),
            'vehicle_type' => $this->whenLoaded('vehicle', fn () => $this->vehicle->type),

            'station_name' => $this->whenLoaded('station', fn () => $this->station->name),
            'station_location' => $this->whenLoaded('station', fn () => $this->station->location),

            'fuel_type_name' => $this->whenLoaded('fuelType', fn () => $this->fuelType->name),
            'fuel_type_price_per_liter' => $this->whenLoaded('fuelType', fn () => (float) $this->fuelType->price_per_liter),
            'fuel_type_currency' => $this->whenLoaded('fuelType', fn () => $this->fuelType->currency),

            'station_daily_info_id' => $this->station_daily_info_id,
        ];
    }
}
