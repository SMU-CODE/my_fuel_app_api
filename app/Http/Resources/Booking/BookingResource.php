<?php

namespace App\Http\Resources\Booking;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\Station\StationResource;
use App\Http\Resources\Vehicle\VehicleResource;
use App\Http\Resources\Shared\FuelTypeResource;
use App\Http\Resources\Station\StationDailyInfoResource;
use App\Http\Resources\Shared\PeriodResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * This resource will typically wrap an 'App\Models\Booking' instance.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'booked_at' => $this->booked_at->toDateTimeString(),
            'type' => $this->type,
            'status' => $this->status,
            'fuel_amount' => (float) $this->fuel_amount,
            'total_price' => (float) $this->total_price,
            'payment_method' => $this->payment_method,
            'notes' => $this->notes,
            'user_id' => $this->user_id,
            'station_id' => $this->station_id,
            'vehicle_qr_code' => $this->vehicle_qr_code,
            'vehicle_id' => $this->vehicle_id,
            'fuel_type_id' => $this->fuel_type_id,
            'station_daily_info_id' => $this->station_daily_info_id,
            'period_id' => $this->period_id,
            'cancellation_date' => $this->cancellation_date ? $this->cancellation_date->toDateTimeString() : null,
            'completion_date' => $this->completion_date ? $this->completion_date->toDateTimeString() : null,

            // Conditionally include relationships when they are loaded
            'user' => UserResource::make($this->whenLoaded('user')),
            'station' => StationResource::make($this->whenLoaded('station')),
            'vehicle' => VehicleResource::make($this->whenLoaded('vehicle')),
            'fuel_type' => FuelTypeResource::make($this->whenLoaded('fuelType')),
            'station_daily_info' => StationDailyInfoResource::make($this->whenLoaded('stationDailyInfo')),
            'period' => PeriodResource::make($this->whenLoaded('period')),
        ];
    }
}
