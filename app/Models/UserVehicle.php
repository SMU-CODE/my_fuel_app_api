<?php

namespace App\Models;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserVehicle extends Model
{
    use HasFactory;

    protected $table = 'user_vehicles';

    protected $primaryKey = 'id';

    public $incrementing = true;

    public $timestamps = false; // Disable Eloquent's default timestamps if link_date is the only timestamp you manage

    protected $fillable = [
        'user_id',
        'vehicle_id',
        'vehicle_qr_code',
        'link_date',
    ];

    protected $casts = [
        'link_date' => 'datetime',
    ];

    /**
     * Get the user that owns the user vehicle.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the vehicle associated with the user vehicle.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'id');
    }

    /**
     * Get the vehicle associated with the user vehicle via QR code.
     */
    public function vehicleByQrCode(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_qr_code', 'qr_code');
    }
}
