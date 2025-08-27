<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Station extends Model
{
    use HasFactory;

    protected $table = 'stations';

    protected $fillable = [
        'name',
        'location',
        'about',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = ['image_url'];
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::url($this->image) : null;
    }

 
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'station_id');
    }

  
    public function stationDailyInfos(): HasMany
    {
        return $this->hasMany(StationDailyInfo::class, 'station_id');
    }

 
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'station_id');
    }

 
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
