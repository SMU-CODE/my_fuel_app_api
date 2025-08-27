<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PricingHistory extends Model
{
    protected $table = 'pricing_histories';
    protected $fillable = ['fuel_type_id', 'price_per_liter', 'start_date', 'end_date', 'setter_id'];

    public function fuelType()
    {
        return $this->belongsTo(FuelType::class);
    }

    public function setter()
    {
        return $this->belongsTo(User::class, 'setter_id');
    }
}
