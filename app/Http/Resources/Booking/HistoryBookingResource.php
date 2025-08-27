<?php

namespace App\Http\Resources\Booking;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HistoryBookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'booked_at' => $this->booked_at?->toDateTimeString(),
            'type' => $this->type,
            'status' => $this->status,
            'fuel_amount' => (float) $this->fuel_amount,
            'total_price' => (float) $this->total_price,
            'payment_method' => $this->payment_method,
            'notes' => $this->notes,
            'vehicle_qr_code' => $this->vehicle_qr_code,
            'cancellation_date' => $this->cancellation_date?->toDateTimeString(),
            'completion_date' => $this->completion_date?->toDateTimeString(),
            'station_name' => $this->whenLoaded('station', fn() => $this->station->name),
            'station_location' => $this->whenLoaded('station', fn() => $this->station->location ?? null), // تم إضافتها لـ show
            'vehicle_owner_name' => $this->whenLoaded('vehicle', fn() => $this->vehicle->owner_name),
            'vehicle_type' => $this->whenLoaded('vehicle', fn() => $this->vehicle->type),
            'vehicle_plate_number' => $this->whenLoaded('vehicle', fn() => $this->vehicle->plate_number ?? null), // تم إضافتها لـ show
            'fuel_type_name' => $this->whenLoaded('fuelType', fn() => $this->fuelType->name),
            'fuel_price_per_liter' => $this->whenLoaded('fuelType', fn() => (float)($this->fuelType->price_per_liter ?? 0)), // تم إضافتها لـ show
            'fuel_currency' => $this->whenLoaded('fuelType', fn() => $this->fuelType->currency ?? null), // تم إضافتها لـ show
            'period_name' => $this->whenLoaded('period', fn() => $this->period->name),
        ];
    }
}
