<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\FuelType;
use App\Models\Booking;
use App\Models\User;
use App\Models\UserVehicle;

class Vehicle extends Model
{
    use HasFactory;

    protected $table = 'vehicles';

    protected $fillable = [
        'owner_name',
        'type',
        'fuel_type_id',
        'engine_number',
        'plate_number',
        'last_refuel_date',
        'is_active',
        'owner_phone',
        'model_year',
        'color',
    ];

    protected $casts = [
        'last_refuel_date' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($vehicle) {
            if (empty($vehicle->qr_code)) {
                $vehicle->qr_code = 'QR' . $vehicle->id;
                $vehicle->save();
            }
        });
    }

    // --- Relationships ---


    public function fuelType(): BelongsTo
    {
        return $this->belongsTo(FuelType::class, 'fuel_type_id');
    }


    public function bookings(): HasMany
    {

        return $this->hasMany(Booking::class, 'vehicle_id');
    }



    public function userVehicles(): HasMany
    {
        return $this->hasMany(UserVehicle::class, 'vehicle_id', 'id');
    }


    public function users()
    {
        return $this->belongsToMany(User::class, 'user_vehicles', 'vehicle_qr_code', 'user_id', 'qr_code', 'id');
    }
}
