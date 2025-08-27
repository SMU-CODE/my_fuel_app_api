<?php

namespace App\Models;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    use HasFactory;

    protected $table = 'periods'; // Explicitly define table name
    protected $primaryKey = 'id'; // Explicitly define primary key
    public $incrementing = true; // IDs are auto-incrementing
    public $timestamps = false; // No `created_at` field, `updated_at` is managed by `useCurrentOnUpdate()` in <?php


    protected $fillable = ['name', 'is_active'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
