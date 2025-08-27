<?php

namespace App\Models;

use App\Models\FuelType;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StationDailyInfo extends Model
{
    use HasFactory;

    protected $table = 'station_daily_infos';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'fuel_type_id',
        'max_bookings',
        'shipped_amount',
        'received_amount',
        'info_date',
        'station_id',
        'status',
        'is_active',
        'expected_shipment',
        'curr_bookings_total',
        'notes',
        'create_at',
        'updated_at'
    ];

    protected $casts = [
        'info_date' => 'date',
        'is_active' => 'boolean',
        'shipped_amount' => 'decimal:2',
        'received_amount' => 'decimal:2',
        'expected_shipment' => 'decimal:2',
        'max_bookings' => 'integer',

    ];

    protected $appends = ['remaining_amount'];

    public function station()
    {
        return $this->belongsTo(Station::class, 'station_id');
    }

    public function fuelType()
    {
        return $this->belongsTo(FuelType::class, 'fuel_type_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'station_daily_info_id');
    }

    public function consumedAmount(): float
    {
        return $this->bookings()->sum('requested_amount');
    }

    public function getRemainingAmountAttribute(): float
    {
        $bookedAmount = $this->bookings()
            ->whereNull('deleted_at')
            ->sum('fuel_amount');

        return (float) $this->received_amount - $bookedAmount;
    }



}
 /*    public function isInfoEmpty(): bool
    {
        return $this->bookings()->count() === 0;
    } */
