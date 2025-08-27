<?php

namespace App\Models;

use App\Models\Booking;
use App\Models\StationDailyInfo;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelType extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;
    protected $table = 'fuel_types';
    protected $fillable = ['name', 'is_active', 'price_per_liter', 'currency'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function pricingHistories()
    {
        return $this->hasMany(PricingHistory::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function stationDailyInfos()
    {
        return $this->hasMany(StationDailyInfo::class);
    }
}
