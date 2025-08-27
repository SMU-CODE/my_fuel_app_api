<?php

namespace App\Http\Resources\Report;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StationDailyInfoReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $bookings = $this->bookings;

        $pending = $bookings->where('status', 'Pending')->count();
        $confirmed = $bookings->where('status', 'Confirmed')->count();
        $completed = $bookings->where('status', 'Completed')->count();
        $cancelled = $bookings->where('status', 'Cancelled')->count();

        $direct = $bookings->where('type', 'Direct')->count();
        $forFriend = $bookings->where('type', 'ForFriend')->count();
        $other = $bookings->where('type', 'Other')->count();

        $cash = $bookings->where('payment_method', 'cash')->count();
        $credit = $bookings->where('payment_method', 'credit_card')->count();
        $mobile = $bookings->where('payment_method', 'mobile_payment')->count();

        $summaryByType = $bookings->groupBy('type')->map(function ($g, $t) {
            return [
                'booking_type' => $t,
                'count' => $g->count(),
                'total_fuel_amount' => (float) $g->sum('fuel_amount'),
                'total_price' => (float) $g->sum('total_price'),
            ];
        })->values()->all();

        $summaryByStatus = $bookings->groupBy('status')->map(function ($g, $s) {
            return [
                'status' => $s,
                'count' => $g->count(),
                'total_fuel_amount' => (float) $g->sum('fuel_amount'),
                'total_price' => (float) $g->sum('total_price'),
            ];
        })->values()->all();

        return [
            'station_id' => $this->station->id,
            'station_name' => $this->station->name,
            'station_location' => $this->station->location,
            'station_image_url' => $this->station->image_url,
            'station_is_active' => (bool) $this->station->is_active,
            'daily_info_id' => $this->id,
            'daily_info_fuel_type_name' => $this->fuelType->name,
            'daily_info_max_bookings_from_db' => (int) $this->max_bookings,
            'daily_info_shipped_amount' => (float) $this->shipped_amount,
            'daily_info_received_amount' => (float) $this->received_amount,
            'daily_info_remaining_amount' => (float) $this->remaining_amount,
            'daily_info_expected_shipment' => (float) $this->expected_shipment,
            'daily_info_status' => (string) $this->status,
            'daily_info_notes' => (string) $this->notes,
            'daily_info_date' => $this->info_date->toDateString(),
            'total_bookings_count' => $bookings->count(),
            'pending_bookings_count' => $pending,
            'confirmed_bookings_count' => $confirmed,
            'completed_bookings_count' => $completed,
            'cancelled_bookings_count' => $cancelled,
            'direct_bookings_count' => $direct,
            'for_friend_bookings_count' => $forFriend,
            'other_bookings_count' => $other,
            'cash_bookings_count' => $cash,
            'credit_card_bookings_count' => $credit,
            'mobile_payment_bookings_count' => $mobile,
            'bookings_summary_by_type' => $summaryByType,
            'bookings_summary_by_status' => $summaryByStatus,
        ];
    }
}
