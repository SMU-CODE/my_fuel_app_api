<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Station;
use App\Models\Vehicle;
use App\Models\FuelType;
use App\Models\StationDailyInfo;
use App\Models\Period;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bookings';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'booked_at',
        'type',
        'status',
        'fuel_amount',
        'total_price',
        'payment_method',
        'notes',
        'user_id',
        'station_id',
        'vehicle_qr_code',
        'vehicle_id',
        'fuel_type_id',
        'station_daily_info_id',
        'cancellation_date',
        'completion_date',
        'period_id',

    ];

    protected $casts = [
        'booked_at' => 'datetime',
        'fuel_amount' => 'decimal:2',
        'total_price' => 'decimal:2',
        'cancellation_date' => 'datetime',
        'completion_date' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function fuelType()
    {
        return $this->belongsTo(FuelType::class);
    }

    public function stationDailyInfo()
    {
        return $this->belongsTo(StationDailyInfo::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
}
